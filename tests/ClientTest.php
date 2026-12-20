<?php

declare(strict_types=1);

namespace Supabase\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Supabase\Client;

final class ClientTest extends TestCase
{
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
