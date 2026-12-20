<?php

declare(strict_types=1);

namespace Supabase\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Supabase\Client;
use Supabase\QueryBuilder;

final class QueryBuilderTest extends TestCase
{
    public function test_it_rejects_invalid_selected_columns(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->select('id;drop table users');
    }

    public function test_it_rejects_negative_limits(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->limit(-1);
    }

    public function test_it_rejects_invalid_order_directions(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->order('id', 'sideways');
    }

    public function test_it_rejects_non_scalar_filter_values(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->builder()->eq(['id' => ['1']]);
    }

    private function builder(): QueryBuilder
    {
        return (new Client('https://example.com', 'key'))->table('users');
    }
}
