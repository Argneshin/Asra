import { LIMITS } from '../config/constants.js';

/**
 * Telegram Mini App `initData` verification.
 *
 *   data_check_string = every field except `hash`, sorted by key, "k=v", joined by "\n"
 *   secret_key        = HMAC-SHA256(key="WebAppData", message=<bot token>)
 *   hash              = hex(HMAC-SHA256(key=secret_key, message=data_check_string))
 *
 * See https://core.telegram.org/bots/webapps#validating-data-received-via-the-mini-app
 */
const encoder = new TextEncoder();

export interface TelegramWebAppUser {
  readonly id: number;
  readonly firstName: string | null;
  readonly lastName: string | null;
  readonly username: string | null;
  readonly languageCode: string | null;
  readonly isPremium: boolean;
}

export type InitDataFailureReason =
  | 'empty_bot_token'
  | 'malformed'
  | 'missing_hash'
  | 'missing_auth_date'
  | 'bad_signature'
  | 'expired';

export interface InitDataValid {
  readonly ok: true;
  /** `auth_date` from the payload, in unix seconds. */
  readonly authDate: number;
  readonly user: TelegramWebAppUser | null;
  readonly queryId: string | null;
  readonly startParam: string | null;
}

export interface InitDataInvalid {
  readonly ok: false;
  readonly reason: InitDataFailureReason;
}

export type InitDataVerification = InitDataValid | InitDataInvalid;

export interface VerifyInitDataOptions {
  /** Defaults to LIMITS.MINIAPP_INITDATA_MAX_AGE_SECONDS (3600). */
  readonly maxAgeSeconds?: number;
  /** Injectable clock, in unix seconds. */
  readonly nowSeconds?: number;
}

function toHex(bytes: Uint8Array): string {
  let hex = '';
  for (const byte of bytes) hex += byte.toString(16).padStart(2, '0');
  return hex;
}

function timingSafeEqualHex(a: string, b: string): boolean {
  if (a.length !== b.length) return false;
  let difference = 0;
  for (let index = 0; index < a.length; index += 1) {
    difference |= a.charCodeAt(index) ^ b.charCodeAt(index);
  }
  return difference === 0;
}

async function hmacSha256Hex(keyMaterial: Uint8Array<ArrayBuffer> | string, message: string): Promise<string> {
  const rawKey = typeof keyMaterial === 'string' ? encoder.encode(keyMaterial) : keyMaterial;
  const key = await globalThis.crypto.subtle.importKey(
    'raw',
    rawKey,
    { name: 'HMAC', hash: 'SHA-256' },
    false,
    ['sign'],
  );
  const signature = await globalThis.crypto.subtle.sign('HMAC', key, encoder.encode(message));
  return toHex(new Uint8Array(signature));
}

/** Builds the data-check-string: all params except `hash`, sorted, `k=v`, newline-joined. */
export function buildInitDataCheckString(params: URLSearchParams): string {
  const entries: Array<[string, string]> = [];
  params.forEach((value, key) => {
    if (key !== 'hash') entries.push([key, value]);
  });
  entries.sort(([left], [right]) => (left < right ? -1 : left > right ? 1 : 0));
  return entries.map(([key, value]) => `${key}=${value}`).join('\n');
}

/** Computes the `hash` Telegram would send for `dataCheckString` and this token. */
export async function computeInitDataHash(
  botToken: string,
  dataCheckString: string,
): Promise<string> {
  const secretKey = await globalThis.crypto.subtle.importKey(
    'raw',
    encoder.encode('WebAppData'),
    { name: 'HMAC', hash: 'SHA-256' },
    false,
    ['sign'],
  );
  const secret = await globalThis.crypto.subtle.sign('HMAC', secretKey, encoder.encode(botToken));
  return hmacSha256Hex(new Uint8Array(secret), dataCheckString);
}

function parseUser(rawUser: string | null): TelegramWebAppUser | null {
  if (rawUser === null || rawUser.length === 0) return null;
  let parsed: unknown;
  try {
    parsed = JSON.parse(rawUser);
  } catch {
    return null;
  }
  if (typeof parsed !== 'object' || parsed === null) return null;
  const record = parsed as Record<string, unknown>;
  if (typeof record['id'] !== 'number') return null;
  return {
    id: record['id'],
    firstName: typeof record['first_name'] === 'string' ? record['first_name'] : null,
    lastName: typeof record['last_name'] === 'string' ? record['last_name'] : null,
    username: typeof record['username'] === 'string' ? record['username'] : null,
    languageCode: typeof record['language_code'] === 'string' ? record['language_code'] : null,
    isPremium: record['is_premium'] === true,
  };
}

/** Verifies `initData`. Never throws on bad input: returns a reason instead. */
export async function verifyTelegramInitData(
  initData: string,
  botToken: string,
  options: VerifyInitDataOptions = {},
): Promise<InitDataVerification> {
  const token = botToken.trim();
  if (token.length === 0) return { ok: false, reason: 'empty_bot_token' };

  const raw = initData.trim();
  if (raw.length === 0 || raw.length > LIMITS.INIT_DATA_MAX_LENGTH) {
    return { ok: false, reason: 'malformed' };
  }

  const params = new URLSearchParams(raw);

  const hash = params.get('hash');
  if (hash === null || hash.length === 0) return { ok: false, reason: 'missing_hash' };

  const rawAuthDate = params.get('auth_date');
  if (rawAuthDate === null || !/^\d{1,12}$/.test(rawAuthDate)) {
    return { ok: false, reason: 'missing_auth_date' };
  }
  const authDate = Number(rawAuthDate);

  const expected = await computeInitDataHash(token, buildInitDataCheckString(params));
  if (!timingSafeEqualHex(expected, hash.toLowerCase())) {
    return { ok: false, reason: 'bad_signature' };
  }

  const nowSeconds = options.nowSeconds ?? Math.floor(Date.now() / 1000);
  const maxAge = options.maxAgeSeconds ?? LIMITS.MINIAPP_INITDATA_MAX_AGE_SECONDS;
  if (nowSeconds - authDate > maxAge) return { ok: false, reason: 'expired' };

  return {
    ok: true,
    authDate,
    user: parseUser(params.get('user')),
    queryId: params.get('query_id'),
    startParam: params.get('start_param'),
  };
}
