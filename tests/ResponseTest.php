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

    public function test_it_exposes_status_body_and_headers(): void
    {
        $response = new Response(
            201,
            ['Content-Type' => 'application/json', 'X-Request-ID' => '123'],
            '{"created":true}'
        );

        self::assertSame(201, $response->status());
        self::assertSame('{"created":true}', $response->body());
        self::assertSame(
            ['Content-Type' => 'application/json', 'X-Request-ID' => '123'],
            $response->headers()
        );
        self::assertSame('123', $response->header('x-request-id'));
    }

    public function test_successful_status_range_is_two_hundred_only(): void
    {
        self::assertFalse((new Response(199, [], ''))->successful());
        self::assertTrue((new Response(200, [], ''))->successful());
        self::assertTrue((new Response(299, [], ''))->successful());
        self::assertFalse((new Response(300, [], ''))->successful());
    }
}
