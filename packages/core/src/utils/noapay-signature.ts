import { LIMITS } from '../config/constants.js';

/**
 * NoaPay webhook signature (v1).
 *
 *   signed payload = `${t}.${rawBody}`          (raw bytes exactly as received)
 *   v1             = hex(HMAC-SHA256(secret, signed payload))
 *   header         = `t=<unix seconds>,v1=<hex>`
 *
 * Verified against the NoaPay published test vector in
 * `packages/core/__tests__/noapay-signature.test.ts`.
 */
const encoder = new TextEncoder();

export interface NoaPaySignatureHeader {
  /** Unix timestamp in seconds, from the `t=` field. */
  readonly timestamp: number;
  /** Hex HMAC-SHA256, from the `v1=` field. */
  readonly signature: string;
}

/** The exact string that is signed. Takes the raw body, never re-serialised JSON. */
export function buildSignedPayload(timestamp: number, rawBody: string): string {
  return `${timestamp}.${rawBody}`;
}

function toHex(bytes: Uint8Array): string {
  let hex = '';
  for (const byte of bytes) hex += byte.toString(16).padStart(2, '0');
  return hex;
}

/** Constant-time comparison of two hex digests. */
export function timingSafeEqualHex(a: string, b: string): boolean {
  if (a.length !== b.length) return false;
  let difference = 0;
  for (let index = 0; index < a.length; index += 1) {
    difference |= a.charCodeAt(index) ^ b.charCodeAt(index);
  }
  return difference === 0;
}

async function hmacSha256Hex(secret: string, message: string): Promise<string> {
  const key = await globalThis.crypto.subtle.importKey(
    'raw',
    encoder.encode(secret),
    { name: 'HMAC', hash: 'SHA-256' },
    false,
    ['sign'],
  );
  const signature = await globalThis.crypto.subtle.sign('HMAC', key, encoder.encode(message));
  return toHex(new Uint8Array(signature));
}

export async function computeNoaPaySignature(
  secret: string,
  timestamp: number,
  rawBody: string,
): Promise<string> {
  return hmacSha256Hex(secret, buildSignedPayload(timestamp, rawBody));
}

/** Parses `t=...,v1=...` in any field order. Returns null when unusable. */
export function parseNoaPaySignatureHeader(header: string): NoaPaySignatureHeader | null {
  const fields = new Map<string, string>();
  for (const part of header.split(',')) {
    const separator = part.indexOf('=');
    if (separator <= 0) continue;
    const name = part.slice(0, separator).trim().toLowerCase();
    const value = part.slice(separator + 1).trim();
    if (name.length > 0 && value.length > 0) fields.set(name, value);
  }
  const rawTimestamp = fields.get('t');
  const signature = fields.get('v1');
  if (rawTimestamp === undefined || signature === undefined) return null;
  if (!/^\d+$/.test(rawTimestamp)) return null;
  if (!/^[0-9a-f]{64}$/i.test(signature)) return null;
  return { timestamp: Number(rawTimestamp), signature: signature.toLowerCase() };
}

export interface VerifyNoaPaySignatureOptions {
  readonly secret: string;
  /** Raw signature header value, e.g. `t=...,v1=...`. */
  readonly header: string;
  /** Raw request body, exactly as received. */
  readonly rawBody: string;
  readonly nowSeconds?: number;
  readonly toleranceSeconds?: number;
}

/** Full verification: shape, freshness window, then constant-time digest compare. */
export async function verifyNoaPaySignature(
  options: VerifyNoaPaySignatureOptions,
): Promise<boolean> {
  if (options.secret.length === 0) return false;

  const parsed = parseNoaPaySignatureHeader(options.header);
  if (parsed === null) return false;

  const nowSeconds = options.nowSeconds ?? Math.floor(Date.now() / 1000);
  const tolerance = options.toleranceSeconds ?? LIMITS.WEBHOOK_TOLERANCE_SECONDS;
  if (Math.abs(nowSeconds - parsed.timestamp) > tolerance) return false;

  const expected = await computeNoaPaySignature(options.secret, parsed.timestamp, options.rawBody);
  return timingSafeEqualHex(expected, parsed.signature);
}
