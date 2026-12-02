export interface HttpRequestInit {
  readonly method?: 'GET' | 'POST' | 'PUT' | 'PATCH' | 'DELETE';
  readonly headers?: Readonly<Record<string, string>>;
  readonly body?: string;
  readonly timeoutMs?: number;
}

export interface HttpResponse<TBody> {
  readonly status: number;
  readonly ok: boolean;
  readonly headers: Readonly<Record<string, string>>;
  readonly body: TBody;
}

/** Outbound HTTP port: bot API, NoaPay, webhooks. */
export interface HttpPort {
  request<TBody>(url: string, init?: HttpRequestInit): Promise<HttpResponse<TBody>>;
  getJson<TBody>(url: string, init?: HttpRequestInit): Promise<TBody>;
  postJson<TBody>(url: string, body: unknown, init?: HttpRequestInit): Promise<TBody>;
}
