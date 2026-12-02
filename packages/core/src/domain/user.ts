/** A Telegram user mirrored from the Bot API. All money is integer Toman. */
export interface User {
  readonly telegramId: number;
  readonly username: string | null;
  readonly firstName: string;
  readonly lastName: string | null;
  readonly balanceToman: number;
  readonly isBanned: boolean;
  readonly isAdmin: boolean;
  /** ISO-8601 UTC timestamp. */
  readonly createdAt: string;
  /** ISO-8601 UTC timestamp. */
  readonly updatedAt: string;
}

/** Name to show in Persian UI: full name, falling back to @username, then id. */
export function displayName(
  user: Pick<User, 'firstName' | 'lastName' | 'username' | 'telegramId'>,
): string {
  const full = [user.firstName, user.lastName].filter((part) => Boolean(part)).join(' ').trim();
  if (full.length > 0) return full;
  if (user.username !== null && user.username.length > 0) return `@${user.username}`;
  return String(user.telegramId);
}

export function isBanned(user: Pick<User, 'isBanned'>): boolean {
  return user.isBanned;
}

/** Whether the user can pay `amountToman` from their balance right now. */
export function canSpend(user: Pick<User, 'balanceToman' | 'isBanned'>, amountToman: number): boolean {
  return !user.isBanned && Number.isInteger(amountToman) && amountToman >= 0 && user.balanceToman >= amountToman;
}
