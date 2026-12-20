<?php

declare(strict_types=1);

namespace Supabase\Exceptions;

use Supabase\Response;

final class QueryException extends SupabaseException
{
    public function __construct(
        string $message,
        private readonly ?Response $response = null,
    ) {
        parent::__construct($message);
    }

    public function response(): ?Response
    {
        return $this->response;
    }
}
