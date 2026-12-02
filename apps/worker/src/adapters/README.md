# Worker adapters

Phase 0 ships no adapters: `src/index.ts` only exposes `/health`.

Later phases implement the `@asra/core` ports here:

| Port (packages/core)   | Cloudflare implementation in this folder |
| ---------------------- | ---------------------------------------- |
| `DatabasePort`         | D1 via the `ASRA_DB` binding             |
| `KvPort`               | KV via the `ASRA_KV` binding             |
| `HttpPort`             | `fetch` with timeouts and JSON helpers   |
| `ClockPort`            | `Date.now()` (the `systemClock` default) |

Rules:

- One file per adapter, e.g. `d1-database.adapter.ts`.
- Adapters translate errors into the core `Result` type; they never throw across the port.
- Keep SQL parameterised — no string interpolation, ever.
- No business rules in adapters; they only move data.
