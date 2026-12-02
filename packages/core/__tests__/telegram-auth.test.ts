import { createHmac } from 'node:crypto';
import { describe, expect, it } from 'vitest';
import {
  buildInitDataCheckString,
  computeInitDataHash,
  verifyTelegramInitData,
} from '../src/utils/telegram-auth';

const BOT_TOKEN = '123456:TEST-bot-token-do-not-use';
const NOW = 1767225600;
const USER = JSON.stringify({
  id: 42,
  first_name: 'آرش',
  username: 'devparsi',
  language_code: 'fa',
  is_premium: true,
});

function sortedEntries(params: Record<string, string>): Array<[string, string]> {
  return Object.entries(params).sort(([left], [right]) => (left < right ? -1 : left > right ? 1 : 0));
}

/** Independent implementation of the Telegram algorithm, using node:crypto. */
function signInitData(params: Record<string, string>): string {
  const dataCheckString = sortedEntries(params)
    .map(([key, value]) => `${key}=${value}`)
    .join('\n');
  const secretKey = createHmac('sha256', 'WebAppData').update(BOT_TOKEN).digest();
  const hash = createHmac('sha256', secretKey).update(dataCheckString).digest('hex');
  const search = new URLSearchParams(params);
  search.set('hash', hash);
  return search.toString();
}

const baseParams = (): Record<string, string> => ({
  auth_date: String(NOW),
  query_id: 'AAHdF6IQAAAAAN0XohaQ',
  user: USER,
});

describe('Telegram Mini App initData verification', () => {
  it('builds the documented data-check-string', () => {
    const params = new URLSearchParams({ auth_date: String(NOW), user: USER });
    expect(buildInitDataCheckString(params)).toBe(`auth_date=${NOW}\nuser=${USER}`);
  });

  it('computes the same hash as the Telegram algorithm', async () => {
    const dataCheckString = `auth_date=${NOW}\nquery_id=AAHdF6IQAAAAAN0XohaQ\nuser=${USER}`;
    const secretKey = createHmac('sha256', 'WebAppData').update(BOT_TOKEN).digest();
    const expected = createHmac('sha256', secretKey).update(dataCheckString).digest('hex');
    await expect(computeInitDataHash(BOT_TOKEN, dataCheckString)).resolves.toBe(expected);
  });

  it('verifies valid initData', async () => {
    const result = await verifyTelegramInitData(signInitData(baseParams()), BOT_TOKEN, {
      nowSeconds: NOW,
    });
    expect(result.ok).toBe(true);
    if (result.ok) {
      expect(result.authDate).toBe(NOW);
      expect(result.user?.id).toBe(42);
      expect(result.user?.username).toBe('devparsi');
      expect(result.queryId).toBe('AAHdF6IQAAAAAN0XohaQ');
    }
  });

  it('rejects a tampered hash', async () => {
    const search = new URLSearchParams(signInitData(baseParams()));
    search.set('hash', 'f'.repeat(64));
    await expect(
      verifyTelegramInitData(search.toString(), BOT_TOKEN, { nowSeconds: NOW }),
    ).resolves.toEqual({ ok: false, reason: 'bad_signature' });
  });

  it('rejects a tampered payload', async () => {
    const initData = signInitData(baseParams()).replace('devparsi', 'attacker');
    await expect(
      verifyTelegramInitData(initData, BOT_TOKEN, { nowSeconds: NOW }),
    ).resolves.toEqual({ ok: false, reason: 'bad_signature' });
  });

  it('rejects expired initData', async () => {
    const initData = signInitData(baseParams());
    await expect(
      verifyTelegramInitData(initData, BOT_TOKEN, { nowSeconds: NOW + 3601 }),
    ).resolves.toEqual({ ok: false, reason: 'expired' });
  });

  it('rejects a missing hash, a missing auth_date and an empty token', async () => {
    const params = new URLSearchParams(baseParams());
    await expect(
      verifyTelegramInitData(params.toString(), BOT_TOKEN, { nowSeconds: NOW }),
    ).resolves.toEqual({ ok: false, reason: 'missing_hash' });
    await expect(
      verifyTelegramInitData('hash=abc', BOT_TOKEN, { nowSeconds: NOW }),
    ).resolves.toEqual({ ok: false, reason: 'missing_auth_date' });
    await expect(
      verifyTelegramInitData(signInitData(baseParams()), '  ', { nowSeconds: NOW }),
    ).resolves.toEqual({ ok: false, reason: 'empty_bot_token' });
  });
});
