<?php

declare(strict_types=1);

namespace Asra\Shared\Ports;

/**
 * Storage port for shared hosting (PDO/MySQL). Mirrors core's DatabasePort.
 * Implementations must always use bound parameters.
 */
interface DatabaseInterface
{
    /**
     * @param array<string|int, mixed> $params
     * @return list<array<string, mixed>>
     */
    public function query(string $sql, array $params = []): array;

    /** @param array<string|int, mixed> $params */
    public function execute(string $sql, array $params = []): int;

    /**
     * @template T
     * @param callable(self): T $work
     * @return T
     */
    public function transaction(callable $work): mixed;
}
