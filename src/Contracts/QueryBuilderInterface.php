<?php

declare(strict_types=1);

namespace Supabase\Contracts;

use Supabase\Response;

interface QueryBuilderInterface
{
    public function select(string ...$columns): static;

    /** @param array<string, mixed> $values */
    public function insert(array $values): static;

    /** @param array<string, mixed> $values */
    public function update(array $values): static;

    public function delete(): static;

    /** @param array<array-key, mixed> $filters */
    public function eq(array $filters): static;

    /** @param array<array-key, mixed> $filters */
    public function neq(array $filters): static;

    /** @param array<array-key, mixed> $filters */
    public function gt(array $filters): static;

    /** @param array<array-key, mixed> $filters */
    public function gte(array $filters): static;

    /** @param array<array-key, mixed> $filters */
    public function lt(array $filters): static;

    /** @param array<array-key, mixed> $filters */
    public function lte(array $filters): static;

    public function limit(int $limit): static;

    public function offset(int $offset): static;

    public function order(string $column, string $direction = 'asc'): static;

    public function get(): Response;

    public function single(): Response;
}
