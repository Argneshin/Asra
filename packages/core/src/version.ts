/**
 * Asra core version.
 *
 * The single source of truth is `/VERSION` at the repository root;
 * `pnpm version:check` fails when this fallback drifts from it.
 * Bundlers may replace `__APP_VERSION__` with the value read from /VERSION.
 */
declare const __APP_VERSION__: string | undefined;

export const FALLBACK_VERSION = '0.1.0';

export const VERSION: string =
  typeof __APP_VERSION__ === 'string' ? __APP_VERSION__ : FALLBACK_VERSION;

/** Resolve the version to report, preferring a runtime-provided value. */
export function resolveVersion(fromEnv?: string): string {
  const value = (fromEnv ?? '').trim();
  return value.length > 0 ? value : VERSION;
}
