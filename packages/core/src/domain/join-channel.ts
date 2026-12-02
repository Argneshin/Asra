export const CHAT_TYPES = ['channel', 'group'] as const;

export type ChatType = (typeof CHAT_TYPES)[number];

/** A channel/group the user must join before using the bot. */
export interface JoinChannel {
  /** UUID (text). */
  readonly id: string;
  /** Telegram chat id, e.g. `-1001234567890`. Kept as text. */
  readonly chatId: string;
  readonly chatType: ChatType;
  readonly title: string;
  readonly inviteLink: string | null;
  readonly isActive: boolean;
  readonly createdAt: string;
  readonly updatedAt: string;
}
