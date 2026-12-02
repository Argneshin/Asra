export const INVOICE_STATUSES = [
  'pending',
  'under_review',
  'paid',
  'rejected',
  'expired',
  'cancelled',
] as const;

export type InvoiceStatus = (typeof INVOICE_STATUSES)[number];

/** Statuses after which an invoice can no longer change. */
export const FINAL_INVOICE_STATUSES = ['paid', 'rejected', 'expired', 'cancelled'] as const;

export interface Invoice {
  /** UUID (text) — stable across surfaces. */
  readonly id: string;
  readonly userTelegramId: number;
  /** Token returned by NoaPay for this payment, when one was created. */
  readonly noapayToken: string | null;
  /** Amount the user is charged, in Toman. */
  readonly amountToman: number;
  /** Amount credited to the user, in Toman. */
  readonly totalToman: number;
  readonly status: InvoiceStatus;
  /** Arbitrary JSON payload stored alongside the invoice. */
  readonly metadata: Record<string, unknown> | null;
  readonly createdAt: string;
  readonly expiresAt: string;
  readonly updatedAt: string;
}

export function isInvoiceOpen(invoice: Pick<Invoice, 'status'>): boolean {
  return invoice.status === 'pending' || invoice.status === 'under_review';
}

export function isInvoiceFinal(invoice: Pick<Invoice, 'status'>): boolean {
  return (FINAL_INVOICE_STATUSES as readonly string[]).includes(invoice.status);
}
