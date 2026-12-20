<?php

declare(strict_types=1);

namespace Supabase;

use InvalidArgumentException;

final class Client
{
    private string $token;

    private int $timeout = 30;

    public function __construct(
        private readonly string $url,
        private readonly string $apiKey,
    ) {
        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException(
                'Invalid Supabase project URL.'
            );
        }

        if (! str_starts_with($url, 'https://')) {
            throw new InvalidArgumentException(
                'Supabase URL must use HTTPS.'
            );
        }

        if ($apiKey === '') {
            throw new InvalidArgumentException(
                'Supabase API key cannot be empty.'
            );
        }

        $this->token = $apiKey;
    }

    /**
     * Set an authenticated user's access token.
     */
    public function setAuth(string $accessToken): self
    {
        if ($accessToken === '') {
            throw new InvalidArgumentException(
                'Access token cannot be empty.'
            );
        }

        $this->token = $accessToken;

        return $this;
    }

    /**
     * Configure request timeout.
     */
    public function timeout(int $seconds): self
    {
        if ($seconds < 1) {
            throw new InvalidArgumentException(
                'Timeout must be greater than zero.'
            );
        }

        $this->timeout = $seconds;

        return $this;
    }

    /**
     * Access a database table.
     */
    public function table(string $table): QueryBuilder
    {
        $query = new Query(
            url: rtrim($this->url, '/'),
            apiKey: $this->apiKey,
            token: $this->token,
            timeout: $this->timeout,
        );

        return new QueryBuilder($query, $table);
    }
}
