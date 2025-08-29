<?php

namespace App\DTO\Request;

use Psr\Http\Message\{RequestInterface, ResponseInterface};

readonly class ExternalRequestDTO
{
    public function __construct(
        public RequestInterface  $request,
        public string            $requestContent,
        public ResponseInterface $response,
        public string            $responseContent
    ) {
    }
}
