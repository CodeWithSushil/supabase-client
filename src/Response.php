<?php

declare(strict_types=1);

namespace Supabase;

use JsonException;

/**
 * Represents an HTTP response from Supabase.
 */
final readonly class Response
{
    /**
     * @param  array<string, string>  $headers
     */
    public function __construct(
        private int $statusCode,
        private array $headers,
        private string $body,
    ) {}

    public function status(): int
    {
        return $this->statusCode;
    }

    public function successful(): bool
    {
        return $this->statusCode >= 200 && $this->statusCode < 300;
    }

    /**
     * @return array<array-key, mixed>|null
     */
    public function json(): ?array
    {
        if ($this->body === '') {
            return null;
        }

        try {
            $data = json_decode(
                $this->body,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $e) {
            throw new \UnexpectedValueException(
                'Invalid JSON response from Supabase.',
                previous: $e
            );
        }

        if (! is_array($data)) {
            return null;
        }

        /** @var array<array-key, mixed> $data */
        return $data;
    }

    public function body(): string
    {
        return $this->body;
    }

    /**
     * @return array<string, string>
     */
    public function headers(): array
    {
        return $this->headers;
    }

    public function header(string $name): ?string
    {
        foreach ($this->headers as $key => $value) {
            if (strcasecmp($key, $name) === 0) {
                return $value;
            }
        }

        return null;
    }
}
