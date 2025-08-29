<?php

namespace App\Exception;

use RuntimeException;
use Throwable;

class ProviderNotFound extends RuntimeException
{
    public function __construct(string $providerCode = '', Throwable $previous = null)
    {
        $message = $providerCode
            ? 'Provider not found for provider code ' . $providerCode
            : 'Provider not found';
        parent::__construct($message, 0, $previous);
    }
}
