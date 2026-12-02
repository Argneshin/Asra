export const TRANSACTION_TYPES = ['deposit', 'withdraw', 'purchase', 'admin_adjust'] as const;

export type TransactionType = (typeof TRANSACTION_TYPES)[number];

/** Types that increase the balance. */
export const CREDIT_TRANSACTION_TYPES = ['deposit', 'admin_adjust'] as const;

/** Types that decrease the balance. */
export const DEBIT_TRANSACTION_TYPES = ['withdraw', 'purchase'] as const;

export interface Transaction {
  /** UUID (text) — stable event id. */
  readonly id: string;
  readonly userTelegramId: number;
  readonly type: TransactionType;
  /** Signed effect on the balance, in Toman, as applied by the ledger. */
  readonly amountToman: number;
  readonly balanceAfterToman: number;
  readonly invoiceId: string | null;
  readonly note: string | null;
  readonly createdAt: string;
}

export function isCredit(transaction: Pick<Transaction, 'type'>): boolean {
  return (CREDIT_TRANSACTION_TYPES as readonly string[]).includes(transaction.type);
}
