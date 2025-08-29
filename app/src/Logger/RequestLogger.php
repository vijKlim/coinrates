<?php

namespace App\Logger;

use App\DTO\Request\ExternalRequestDTO;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;


class RequestLogger
{
    private ?Request $incomingRequest = null;
    private ?Response $outgoingResponse = null;
    /**
     * @var ExternalRequestDTO[]
     */
    private array $externals = [];
    private float $startTime;

    public function __construct(
        private readonly SerializerInterface $serializer,
        private readonly LoggerInterface $logger
    ){
    }

    public function logIncoming(Request $request): void
    {
        $this->incomingRequest = $request;
        $this->startTime = microtime(true);
    }

    public function logOutgoing(Response $response): void
    {
        $this->outgoingResponse = $response;
    }

    public function pushExternal(ExternalRequestDTO $dto): void
    {
        $this->externals[] = $dto;
    }

    public function isActive(): bool
    {
        return $this->incomingRequest !== null || count($this->externals) > 0;
    }

    public function save(): void
    {
        if (!$this->isActive()) {
            return;
        }

        if ($this->incomingRequest) {
            $route = $this->incomingRequest->attributes->get('_route');
            if (in_array($route, ['health_check', 'api_health_check'], true)) {
                return;
            }
        }

        $duration = isset($this->startTime) ? round((microtime(true) - $this->startTime) * 1000) : null;

        if ($this->incomingRequest && $this->outgoingResponse) {
            $this->logger->info($this->serializer->serialize([
                'type' => 'incoming',
                'time' => date('Y-m-d H:i:s'),
                'duration' => $duration,
                'uri' => $this->incomingRequest->getUri(),
                'method' => $this->incomingRequest->getMethod(),
                'request' => [
                    'headers' => $this->incomingRequest->headers->all(),
                    'body' => $this->incomingRequest->getContent(),
                ],
                'response' => [
                    'status' => $this->outgoingResponse->getStatusCode(),
                    'headers' => $this->outgoingResponse->headers->all(),
                    'body' => $this->outgoingResponse->getContent(),
                ],
            ], 'json'));
        }

        foreach ($this->externals as $external) {
            $this->logger->info($this->serializer->serialize([
                'type' => 'external',
                'time' => date('Y-m-d H:i:s'),
                'uri' => (string) $external->request->getUri(),
                'method' => $external->request->getMethod(),
                'request' => [
                    'headers' => $external->request->getHeaders(),
                    'body' => $external->requestContent,
                ],
                'response' => [
                    'status' => $external->response->getStatusCode(),
                    'headers' => $external->response->getHeaders(),
                    'body' => $external->responseContent,
                ],
            ], 'json'));
        }
    }
}
