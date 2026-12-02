<?php

declare(strict_types=1);

namespace Asra\Shared\Domain;

/** Mirrors packages/core/src/domain/transaction.ts. */
final readonly class Transaction
{
    public const TYPES = ['deposit', 'withdraw', 'purchase', 'admin_adjust'];

    public const CREDIT_TYPES = ['deposit', 'admin_adjust'];

    public function __construct(
        public string $id,
        public int $userTelegramId,
        public string $type,
        public int $amountToman,
        public int $balanceAfterToman,
        public ?string $invoiceId,
        public ?string $note,
        public string $createdAt,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (string) ($row['id'] ?? ''),
            userTelegramId: (int) ($row['user_telegram_id'] ?? 0),
            type: (string) ($row['type'] ?? 'deposit'),
            amountToman: (int) ($row['amount_toman'] ?? 0),
            balanceAfterToman: (int) ($row['balance_after_toman'] ?? 0),
            invoiceId: isset($row['invoice_id']) ? (string) $row['invoice_id'] : null,
            note: isset($row['note']) ? (string) $row['note'] : null,
            createdAt: (string) ($row['created_at'] ?? ''),
        );
    }

    public function isCredit(): bool
    {
        return in_array($this->type, self::CREDIT_TYPES, true);
    }
}
