<?php

declare(strict_types=1);

namespace Supabase\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Supabase\Client;
use Supabase\QueryBuilder;

final class ClientTest extends TestCase
{
    public function test_it_accepts_a_valid_configuration_and_returns_a_builder(): void
    {
        $client = new Client('https://example.com/', 'key');

        self::assertInstanceOf(QueryBuilder::class, $client->table('users'));
    }

    public function test_it_supports_fluent_authentication_and_timeout_configuration(): void
    {
        $client = new Client('https://example.com', 'key');

        self::assertSame($client, $client->setAuth('access-token'));
        self::assertSame($client, $client->timeout(60));
    }

    #[DataProvider('invalidConfigurations')]
    public function test_it_rejects_invalid_configurations(
        string $url,
        string $apiKey,
    ): void {
        $this->expectException(InvalidArgumentException::class);

        new Client($url, $apiKey);
    }

    public static function invalidConfigurations(): array
    {
        return [
            'non-URL' => ['not-a-url', 'key'],
            'insecure URL' => ['http://example.com', 'key'],
            'empty API key' => ['https://example.com', ''],
        ];
    }

    public function test_it_rejects_an_empty_access_token(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Client('https://example.com', 'key'))->setAuth('');
    }

    public function test_it_rejects_a_non_positive_timeout(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Client('https://example.com', 'key'))->timeout(0);
    }
}
