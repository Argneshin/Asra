import { Hono } from 'hono';
import { resolveVersion } from '@asra/core';

/**
 * Phase 0 worker: a health endpoint only.
 * Bot handlers, webhooks and the Mini App API arrive in later phases.
 */
export interface WorkerEnv {
  readonly ASRA_DB: D1Database;
  readonly ASRA_KV: KVNamespace;
  readonly APP_VERSION?: string;
  readonly TELEGRAM_BOT_USERNAME?: string;
  readonly TELEGRAM_BOT_TOKEN?: string;
  readonly TELEGRAM_ADMIN_USER_ID?: string;
  readonly NOAPAY_API_KEY?: string;
  readonly NOAPAY_WEBHOOK_SECRET?: string;
  readonly WEB_SESSION_SECRET?: string;
}

const app = new Hono<{ Bindings: WorkerEnv }>();

app.get('/health', (context) => {
  const version = resolveVersion(context.env.APP_VERSION);
  return context.json({ ok: true, version });
});

app.notFound((context) =>
  context.json({ ok: false, error: 'not_found' }, 404),
);

app.onError((error, context) => {
  console.error('unhandled worker error', error);
  return context.json({ ok: false, error: 'internal_error' }, 500);
});

export default app;
