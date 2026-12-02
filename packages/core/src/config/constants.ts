/** Hard limits shared by every surface (worker, mini app, admin, PHP parity). */
export const LIMITS = {
  /** All money is INTEGER Toman; largest single amount we accept. */
  TOMAN_MAX: 100_000_000_000,
  NOTE_MAX_LENGTH: 512,
  USERNAME_MAX_LENGTH: 32,
  /** Invoice lifetime, in seconds. */
  INVOICE_EXPIRY_SECONDS: 1800,
  /** Accepted clock skew for signed webhooks, in seconds. */
  WEBHOOK_TOLERANCE_SECONDS: 300,
  /** Maximum age of Telegram Mini App initData, in seconds. */
  MINIAPP_INITDATA_MAX_AGE_SECONDS: 3600,
  INIT_DATA_MAX_LENGTH: 8192,
} as const;

/** Defaults used when a value is not configured. Never business constants. */
export const DEFAULTS = {
  CURRENCY: 'TOMAN',
  CURRENCY_FA: 'تومان',
  TOMAN_PER_RIAL: 10,
  PAGE_SIZE: 20,
} as const;

/**
 * Phase 0 feature flags. Every one is OFF: no business logic ships yet.
 * Flip a flag only together with the phase that implements it.
 */
export const FEATURE_FLAGS = {
  MINIAPP_ENABLED: false,
  ADMIN_PANEL_ENABLED: false,
  PAYMENTS_ENABLED: false,
} as const;

export type FeatureFlag = keyof typeof FEATURE_FLAGS;
