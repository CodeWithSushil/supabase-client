<?php

declare(strict_types=1);

namespace Supabase\Tests;

use PHPUnit\Framework\TestCase;
use Supabase\Response;
use UnexpectedValueException;

final class ResponseTest extends TestCase
{
    public function test_it_decodes_json_objects(): void
    {
        $response = new Response(200, [], '{"id":1}');

        self::assertSame(['id' => 1], $response->json());
        self::assertTrue($response->successful());
    }

    public function test_it_decodes_json_arrays(): void
    {
        $response = new Response(200, [], '[{"id":1},{"id":2}]');

        self::assertSame([['id' => 1], ['id' => 2]], $response->json());
    }

    public function test_it_returns_null_for_empty_or_non_array_json(): void
    {
        self::assertNull((new Response(204, [], ''))->json());
        self::assertNull((new Response(200, [], '"value"'))->json());
    }

    public function test_it_throws_for_invalid_json(): void
    {
        $this->expectException(UnexpectedValueException::class);

        (new Response(200, [], '{'))->json();
    }

    public function test_it_reads_headers_case_insensitively(): void
    {
        $response = new Response(200, ['Content-Type' => 'application/json'], '');

        self::assertSame('application/json', $response->header('content-type'));
        self::assertNull($response->header('missing'));
    }
}
