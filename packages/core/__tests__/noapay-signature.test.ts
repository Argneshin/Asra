import { describe, expect, it } from 'vitest';
import {
  buildSignedPayload,
  computeNoaPaySignature,
  parseNoaPaySignatureHeader,
  verifyNoaPaySignature,
} from '../src/utils/noapay-signature';

/** NoaPay published test vector. Do not edit these values. */
const SECRET = 'noapay_test_secret_do_not_use';
const T = 1767225600;
const BODY =
  '{"event":"invoice.confirmed","invoice_token":"abc123","order_code":"ORD1","status":"confirmed","quantity":1,"stars_count":1,"total_toman":"100007.00","metadata":"order-1001","timestamp":"2026-01-01T00:00:00.000Z"}';
const SIGNATURE = '486e7c661484f3cc0fda57067cf52684114e62fdafc10bcdcc4612da445ceb35';
const HEADER = `t=1767225600,v1=${SIGNATURE}`;
const BASE = { secret: SECRET, header: HEADER, rawBody: BODY };

describe('NoaPay webhook signature (v1)', () => {
  it('signs exactly as the NoaPay spec does', async () => {
    expect(buildSignedPayload(T, BODY)).toBe(`${T}.${BODY}`);
    await expect(computeNoaPaySignature(SECRET, T, BODY)).resolves.toBe(SIGNATURE);
  });

  it('parses the t/v1 header', () => {
    expect(parseNoaPaySignatureHeader(HEADER)).toEqual({ timestamp: T, signature: SIGNATURE });
    expect(parseNoaPaySignatureHeader(`v1=${SIGNATURE},t=${T}`)).toEqual({
      timestamp: T,
      signature: SIGNATURE,
    });
    expect(parseNoaPaySignatureHeader('nonsense')).toBeNull();
  });

  it('verifies the spec vector', async () => {
    await expect(verifyNoaPaySignature({ ...BASE, nowSeconds: T })).resolves.toBe(true);
  });

  it('rejects a tampered body', async () => {
    const tampered = BODY.replace('"total_toman":"100007.00"', '"total_toman":"999999.00"');
    await expect(
      verifyNoaPaySignature({ ...BASE, rawBody: tampered, nowSeconds: T }),
    ).resolves.toBe(false);
  });

  it('rejects a stale timestamp', async () => {
    await expect(verifyNoaPaySignature({ ...BASE, nowSeconds: T + 3600 })).resolves.toBe(false);
  });

  it('rejects a wrong secret, a missing signature and an empty body', async () => {
    await expect(verifyNoaPaySignature({ ...BASE, secret: 'other', nowSeconds: T })).resolves.toBe(
      false,
    );
    await expect(verifyNoaPaySignature({ ...BASE, header: `t=${T}`, nowSeconds: T })).resolves.toBe(
      false,
    );
    await expect(verifyNoaPaySignature({ ...BASE, rawBody: '', nowSeconds: T })).resolves.toBe(
      false,
    );
  });
});
