export interface KvPutOptions {
  /** Seconds until the entry expires. */
  readonly expirationTtl?: number;
  readonly metadata?: unknown;
}

/** Key/value port (Cloudflare KV in the Worker, file cache on PHP). */
export interface KvPort {
  get(key: string): Promise<string | null>;
  getJson<TValue>(key: string): Promise<TValue | null>;
  put(key: string, value: string, options?: KvPutOptions): Promise<void>;
  delete(key: string): Promise<void>;
  list(prefix?: string): Promise<readonly string[]>;
}
