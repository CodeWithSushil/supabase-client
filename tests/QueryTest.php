<?php

declare(strict_types=1);

namespace Supabase\Tests;

use PHPUnit\Framework\TestCase;
use Supabase\Exceptions\SupabaseException;
use Supabase\Query;

final class QueryTest extends TestCase
{
    public function test_it_rejects_invalid_table_names(): void
    {
        $query = $this->query();

        foreach (['', 'users;drop', '123users', str_repeat('a', 64)] as $table) {
            try {
                $query->execute($table);
                self::fail('Invalid table name was accepted.');
            } catch (SupabaseException $exception) {
                self::assertSame('Invalid table name.', $exception->getMessage());
            }
        }
    }

    public function test_it_rejects_an_empty_http_method(): void
    {
        $this->expectException(SupabaseException::class);
        $this->expectExceptionMessage('HTTP method cannot be empty.');

        $this->query()->execute('users', '');
    }

    public function test_it_accepts_valid_table_names(): void
    {
        $query = $this->query();
        $reflection = new \ReflectionClass($query);
        $validateTable = $reflection->getMethod('validateTable');

        self::assertNull($validateTable->invoke($query, 'user_profiles'));
        self::assertNull($validateTable->invoke($query, 'users_2'));
    }

    public function test_it_rejects_values_that_cannot_be_encoded_as_json(): void
    {
        $query = $this->query();

        try {
            $query->execute(
                'users',
                'POST',
                body: ['invalid' => INF]
            );
            self::fail('Invalid JSON body was accepted.');
        } catch (SupabaseException $exception) {
            self::assertSame('Unable to encode request body.', $exception->getMessage());
        }
    }

    private function query(): Query
    {
        return new Query('https://example.invalid', 'key', 'token');
    }
}
