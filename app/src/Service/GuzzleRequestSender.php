<?php

namespace App\Service;

use App\Constant\ContentTypes;
use App\DTO\Request\ExternalRequestDTO;
use App\Logger\RequestLogger;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\RequestInterface;
use Symfony\Component\HttpFoundation\Request as FoundationRequest;

class GuzzleRequestSender
{
    private array $additionalParameters = [RequestOptions::ALLOW_REDIRECTS => false, RequestOptions::TIMEOUT => 30];

    public function __construct(
        private readonly ClientInterface $httpClient,
        private readonly RequestLogger $logger
    ) {
    }

    public function get(string $url, array $headers = []): array
    {
        var_dump($url);
        return $this->sendRequest(new Request(FoundationRequest::METHOD_GET, $url, $headers));
    }

    public function post(
        string $url,
        array $parameters,
        array $headers = [],
        int $jsonEncodeFlag = 0
    ): array {
        [$body, $headers] = $this->prepareRequestBodyAndHeaders($parameters, $headers, $jsonEncodeFlag);

        return $this->sendRequest(new Request(FoundationRequest::METHOD_POST, $url, $headers, $body));
    }

    private function prepareRequestBodyAndHeaders(
        array $parameters,
        array $headers = [],
        int $jsonEncodeFlag = 0
    ): array {
        if (
            isset($headers[ContentTypes::HEADER_NAME])
            && $headers[ContentTypes::HEADER_NAME] === ContentTypes::URL_ENCODED_FORM
        ) {
            $body = http_build_query($parameters);
        } else {
            $body = json_encode($parameters, $jsonEncodeFlag);
            $headers['Content-Length']          = strlen($body);
            $headers[ContentTypes::HEADER_NAME] = ContentTypes::JSON_TYPE;
        }

        return [$body, $headers];
    }

    public function sendRequest(RequestInterface $request): array
    {
        $requestContent = $request->getBody()->getContents();

        try {
            $response = $this->httpClient->send($request, $this->additionalParameters);
        } catch (ConnectException $exception) {
            if ($exception->getHandlerContext()['errno'] == CURLE_OPERATION_TIMEDOUT) {
                $response = 'connection timeout';
            } else {
                $response = 'connection cannot be established';
            }
        } catch (GuzzleException $exception) {
            $response = $exception->getResponse() ?? $exception->getMessage();
        }

        if (is_string($response)) {
            return ['body' => $response];
        }

        $responseContent = $response ? $response->getBody()->getContents() : null;
        $this->logger->pushExternal(new ExternalRequestDTO($request, $requestContent, $response, $responseContent));

        return [
            'statusCode' => $response ? $response->getStatusCode() : null,
            'body'       => $responseContent,
            'headers'    => $response ? $response->getHeaders() : null,
        ];
    }
}
