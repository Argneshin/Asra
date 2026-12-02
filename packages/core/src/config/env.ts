import { z } from 'zod';
import { BRANDING } from './branding.js';
import { FALLBACK_VERSION } from '../version.js';

/**
 * A `.env` / wrangler var is a string; a test may pass a real boolean.
 * Accept both, reject anything else.
 */
const booleanish = z.preprocess((value) => {
  if (typeof value === 'boolean') return value;
  if (typeof value === 'string') {
    const normalized = value.trim().toLowerCase();
    if (['1', 'true', 'yes', 'on'].includes(normalized)) return true;
    if (['0', 'false', 'no', 'off', ''].includes(normalized)) return false;
  }
  return value;
}, z.boolean());

/**
 * Every environment variable the project understands.
 * Missing optional values default to empty strings, never to secrets.
 */
export const envSchema = z.object({
  APP_VERSION: z.string().min(1).default(FALLBACK_VERSION),
  APP_ENV: z.enum(['development', 'staging', 'production', 'test']).default('development'),
  APP_URL: z.string().url().default('https://isAsra.example.com'),

  TELEGRAM_BOT_TOKEN: z.string().default(''),
  TELEGRAM_BOT_USERNAME: z.string().min(1).default(BRANDING.botUsername),
  TELEGRAM_ADMIN_USER_ID: z
    .string()
    .regex(/^\d*$/, 'TELEGRAM_ADMIN_USER_ID must contain digits only')
    .default(''),

  NOAPAY_BASE_URL: z.string().url().default('https://noapay.org'),
  NOAPAY_API_KEY: z.string().default(''),
  NOAPAY_WEBHOOK_SECRET: z.string().default(''),
  NOAPAY_USE_MOCK: booleanish.default(true),

  D1_DATABASE_ID: z.string().default(''),
  D1_DATABASE_NAME: z.string().default('asra'),

  MYSQL_HOST: z.string().default('localhost'),
  MYSQL_PORT: z.coerce.number().int().min(1).max(65535).default(3306),
  MYSQL_DATABASE: z.string().default('asra'),
  MYSQL_USER: z.string().default(''),
  MYSQL_PASSWORD: z.string().default(''),

  CLOUDFLARE_API_TOKEN: z.string().default(''),
  CLOUDFLARE_ACCOUNT_ID: z.string().default(''),

  MINIAPP_INITDATA_MAX_AGE_SECONDS: z.coerce.number().int().positive().default(3600),
  WEB_SESSION_SECRET: z.string().default(''),
});

export type Env = z.infer<typeof envSchema>;
export type EnvSource = Record<string, string | undefined>;

export class EnvValidationError extends Error {
  readonly issues: readonly string[];

  constructor(issues: readonly string[]) {
    super(`Invalid environment: ${issues.join('; ')}`);
    this.name = 'EnvValidationError';
    this.issues = issues;
  }
}

function runtimeEnv(): EnvSource {
  const runtime = globalThis as { process?: { env?: EnvSource } };
  return runtime.process?.env ?? {};
}

/** Validate an environment source. Throws EnvValidationError on invalid input. */
export function parseEnv(source: EnvSource = runtimeEnv()): Env {
  const parsed = envSchema.safeParse(source);
  if (!parsed.success) {
    throw new EnvValidationError(
      parsed.error.issues.map((issue) => {
        const path = issue.path.join('.');
        return `${path.length > 0 ? path : '(root)'}: ${issue.message}`;
      }),
    );
  }
  return parsed.data;
}

let cachedEnv: Env | undefined;

/** Validate the process environment once, then reuse it. */
export function loadEnv(source?: EnvSource): Env {
  if (source === undefined && cachedEnv !== undefined) return cachedEnv;
  const env = parseEnv(source ?? runtimeEnv());
  if (source === undefined) cachedEnv = env;
  return env;
}

/** Test helper: forget the cached environment. */
export function resetEnvCache(): void {
  cachedEnv = undefined;
}
