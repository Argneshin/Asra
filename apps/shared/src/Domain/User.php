<?php

declare(strict_types=1);

namespace Asra\Shared\Domain;

/** Mirrors packages/core/src/domain/user.ts. Money is integer Toman. */
final readonly class User
{
    public function __construct(
        public int $telegramId,
        public ?string $username,
        public string $firstName,
        public ?string $lastName,
        public int $balanceToman,
        public bool $isBanned,
        public bool $isAdmin,
        public string $createdAt,
        public string $updatedAt,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromRow(array $row): self
    {
        return new self(
            telegramId: (int) ($row['telegram_id'] ?? 0),
            username: isset($row['username']) ? (string) $row['username'] : null,
            firstName: (string) ($row['first_name'] ?? ''),
            lastName: isset($row['last_name']) ? (string) $row['last_name'] : null,
            balanceToman: (int) ($row['balance_toman'] ?? 0),
            isBanned: (bool) ($row['is_banned'] ?? false),
            isAdmin: (bool) ($row['is_admin'] ?? false),
            createdAt: (string) ($row['created_at'] ?? ''),
            updatedAt: (string) ($row['updated_at'] ?? ''),
        );
    }

    public function displayName(): string
    {
        $full = trim($this->firstName . ' ' . (string) $this->lastName);
        if ($full !== '') {
            return $full;
        }
        if ($this->username !== null && $this->username !== '') {
            return '@' . $this->username;
        }

        return (string) $this->telegramId;
    }

    public function canSpend(int $amountToman): bool
    {
        return !$this->isBanned && $amountToman >= 0 && $this->balanceToman >= $amountToman;
    }
}
