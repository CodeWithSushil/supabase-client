<?php

declare(strict_types=1);

namespace Supabase;

use InvalidArgumentException;
use Supabase\Contracts\QueryBuilderInterface;

final class QueryBuilder implements QueryBuilderInterface
{
    private string $method = 'GET';

    /** @var array<string, string> */
    private array $params = [];

    /** @var array<string, mixed>|null */
    private ?array $body = null;

    /** @var list<string> */
    private array $prefer = [];

    private bool $singleResult = false;

    public function __construct(
        private readonly Query $query,
        private readonly string $table,
    ) {
        $this->params['select'] = '*';
    }

    public function select(string ...$columns): static
    {
        if ($columns === []) {
            $this->params['select'] = '*';

            return $this;
        }

        foreach ($columns as $column) {
            if (! preg_match('/^[a-zA-Z_][a-zA-Z0-9_.$]*(\(\))?$/D', $column)) {
                throw new InvalidArgumentException(
                    "Invalid column name: {$column}"
                );
            }
        }

        $this->params['select'] = implode(',', $columns);

        return $this;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function insert(array $values): static
    {
        $this->method = 'POST';
        $this->body = $values;
        $this->prefer = ['return=representation'];

        return $this;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function update(array $values): static
    {
        $this->method = 'PATCH';
        $this->body = $values;
        $this->prefer = ['return=representation'];

        return $this;
    }

    public function delete(): static
    {
        $this->method = 'DELETE';
        $this->prefer = ['return=representation'];

        return $this;
    }

    /**
     * @param  array<array-key, mixed>  $filters
     */
    public function eq(array $filters): static
    {
        return $this->addFilters('eq', $filters);
    }

    /**
     * @param  array<array-key, mixed>  $filters
     */
    public function neq(array $filters): static
    {
        return $this->addFilters('neq', $filters);
    }

    /**
     * @param  array<array-key, mixed>  $filters
     */
    public function gt(array $filters): static
    {
        return $this->addFilters('gt', $filters);
    }

    /**
     * @param  array<array-key, mixed>  $filters
     */
    public function gte(array $filters): static
    {
        return $this->addFilters('gte', $filters);
    }

    /**
     * @param  array<array-key, mixed>  $filters
     */
    public function lt(array $filters): static
    {
        return $this->addFilters('lt', $filters);
    }

    /**
     * @param  array<array-key, mixed>  $filters
     */
    public function lte(array $filters): static
    {
        return $this->addFilters('lte', $filters);
    }

    public function limit(int $limit): static
    {
        if ($limit < 0) {
            throw new InvalidArgumentException(
                'Limit cannot be negative.'
            );
        }

        $this->params['limit'] = (string) $limit;

        return $this;
    }

    public function offset(int $offset): static
    {
        if ($offset < 0) {
            throw new InvalidArgumentException(
                'Offset cannot be negative.'
            );
        }

        $this->params['offset'] = (string) $offset;

        return $this;
    }

    public function order(
        string $column,
        string $direction = 'asc'
    ): static {
        if (! preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/D', $column)) {
            throw new InvalidArgumentException('Invalid order column.');
        }

        $direction = strtolower($direction);

        if (! in_array($direction, ['asc', 'desc'], true)) {
            throw new InvalidArgumentException(
                'Order direction must be asc or desc.'
            );
        }

        $this->params['order'] = $column.'.'.$direction;

        return $this;
    }

    public function single(): Response
    {
        $this->singleResult = true;

        return $this->execute();
    }

    public function get(): Response
    {
        return $this->execute();
    }

    /**
     * @param  array<array-key, mixed>  $filters
     */
    private function addFilters(
        string $operator,
        array $filters
    ): static {
        foreach ($filters as $column => $value) {
            if (
                ! is_string($column)
                || ! preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/D', $column)
            ) {
                throw new InvalidArgumentException(
                    'Invalid filter column.'
                );
            }

            $this->params[$column] = $operator.'.'.$this->formatValue($value);
        }

        return $this;
    }

    private function formatValue(mixed $value): string
    {
        return match (true) {
            $value === null => 'null',
            is_bool($value) => $value ? 'true' : 'false',
            is_scalar($value) => (string) $value,
            default => throw new InvalidArgumentException(
                'Filter values must be scalar or null.'
            ),
        };
    }

    private function execute(): Response
    {
        return $this->query->execute(
            table: $this->table,
            method: $this->method,
            params: $this->params,
            body: $this->body,
            prefer: $this->prefer,
            single: $this->singleResult,
        );
    }
}
