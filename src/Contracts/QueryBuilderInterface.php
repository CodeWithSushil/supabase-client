<?php

declare(strict_types=1);

namespace Supabase\Contracts;

use Supabase\Response;

interface QueryBuilderInterface
{
    public function select(string ...$columns): static;

    public function insert(array $values): static;

    public function update(array $values): static;

    public function delete(): static;

    public function eq(array $filters): static;

    public function neq(array $filters): static;

    public function gt(array $filters): static;

    public function gte(array $filters): static;

    public function lt(array $filters): static;

    public function lte(array $filters): static;

    public function limit(int $limit): static;

    public function offset(int $offset): static;

    public function order(string $column, string $direction = 'asc'): static;

    public function get(): Response;

    public function single(): Response;
}
