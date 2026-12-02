<?php

declare(strict_types=1);

namespace Asra\Shared\Domain;

/** Mirrors packages/core/src/domain/invoice.ts. */
final readonly class Invoice
{
    public const STATUSES = ['pending', 'under_review', 'paid', 'rejected', 'expired', 'cancelled'];

    public const FINAL_STATUSES = ['paid', 'rejected', 'expired', 'cancelled'];

    public function __construct(
        public string $id,
        public int $userTelegramId,
        public ?string $noapayToken,
        public int $amountToman,
        public int $totalToman,
        public string $status,
        public ?string $metadata,
        public string $createdAt,
        public string $expiresAt,
        public string $updatedAt,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (string) ($row['id'] ?? ''),
            userTelegramId: (int) ($row['user_telegram_id'] ?? 0),
            noapayToken: isset($row['noapay_token']) ? (string) $row['noapay_token'] : null,
            amountToman: (int) ($row['amount_toman'] ?? 0),
            totalToman: (int) ($row['total_toman'] ?? 0),
            status: (string) ($row['status'] ?? 'pending'),
            metadata: isset($row['metadata']) ? (string) $row['metadata'] : null,
            createdAt: (string) ($row['created_at'] ?? ''),
            expiresAt: (string) ($row['expires_at'] ?? ''),
            updatedAt: (string) ($row['updated_at'] ?? ''),
        );
    }

    public function isOpen(): bool
    {
        return in_array($this->status, ['pending', 'under_review'], true);
    }

    public function isFinal(): bool
    {
        return in_array($this->status, self::FINAL_STATUSES, true);
    }
}
