<?php

declare(strict_types=1);

namespace Supabase;

use JsonException;
use Supabase\Exceptions\ConnectionException;
use Supabase\Exceptions\QueryException;
use Supabase\Exceptions\SupabaseException;

final class Query
{
    public function __construct(
        private readonly string $url,
        private readonly string $apiKey,
        private readonly string $token,
        private readonly int $timeout = 30,
    ) {}

    /**
     * Execute a PostgREST query.
     *
     * @param  array<string, string>  $params
     * @param  array<string, mixed>|null  $body
     * @param  list<string>  $prefer
     */
    public function execute(
        string $table,
        string $method = 'GET',
        array $params = [],
        ?array $body = null,
        array $prefer = [],
        bool $single = false,
    ): Response {
        $this->validateTable($table);

        if ($method === '') {
            throw new SupabaseException('HTTP method cannot be empty.');
        }

        $endpoint = $this->url.'/rest/v1/'.rawurlencode($table);

        if ($params !== []) {
            $endpoint .= '?'.http_build_query(
                $params,
                '',
                '&',
                PHP_QUERY_RFC3986
            );
        }

        $headers = [
            'apikey: '.$this->apiKey,
            'Authorization: Bearer '.$this->token,
            'Accept: application/json',
            'Content-Type: application/json',
        ];

        if ($prefer !== []) {
            $headers[] = 'Prefer: '.implode(',', $prefer);
        }

        if ($single) {
            $headers[] = 'Accept: application/vnd.pgrst.object+json';
        }

        $curl = curl_init($endpoint);

        if ($curl === false) {
            throw new ConnectionException('Unable to initialize cURL.');
        }

        $responseHeaders = [];

        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,

            CURLOPT_HEADERFUNCTION => static function (
                \CurlHandle $handle,
                string $header
            ) use (&$responseHeaders): int {
                $length = strlen($header);
                $parts = explode(':', $header, 2);

                if (count($parts) === 2) {
                    $responseHeaders[trim($parts[0])] = trim($parts[1]);
                }

                return $length;
            },
        ];

        if ($body !== null) {
            try {
                $options[CURLOPT_POSTFIELDS] = json_encode(
                    $body,
                    JSON_THROW_ON_ERROR
                );
            } catch (JsonException $e) {
                curl_close($curl);

                throw new SupabaseException(
                    'Unable to encode request body.',
                    previous: $e
                );
            }
        }

        curl_setopt_array($curl, $options);

        $result = curl_exec($curl);

        if ($result === false) {
            $error = curl_error($curl);
            unset($curl);

            throw new ConnectionException(
                'Supabase connection failed: '.$error
            );
        }

        if (! is_string($result)) {
            unset($curl);

            throw new ConnectionException(
                'Supabase connection returned an unexpected response.'
            );
        }

        $statusCode = (int) curl_getinfo(
            $curl,
            CURLINFO_HTTP_CODE
        );

        unset($curl);

        $response = new Response(
            $statusCode,
            $responseHeaders,
            $result
        );

        if (! $response->successful()) {
            throw new QueryException(
                $this->extractError($response),
                $response
            );
        }

        return $response;
    }

    private function validateTable(string $table): void
    {
        if (
            $table === ''
            || strlen($table) > 63
            || ! preg_match('/^[a-zA-Z_][a-zA-Z0-9_$]*$/D', $table)
        ) {
            throw new SupabaseException('Invalid table name.');
        }
    }

    private function extractError(Response $response): string
    {
        $data = $response->json();

        if (isset($data['message']) && is_string($data['message'])) {
            return $data['message'];
        }

        return 'Supabase request failed with HTTP status '
            .$response->status();
    }
}
