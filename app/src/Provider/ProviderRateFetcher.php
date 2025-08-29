<?php

namespace App\Provider;

use App\Entity\RatePair;
use App\Service\GuzzleRequestSender;

readonly class ProviderRateFetcher
{
    public function __construct(
        private GuzzleRequestSender $http,
    ) {
    }

    /**
     * @param RatePair[] $pairs
     */
    public function fetch(Provider $provider, array $pairs): array
    {
        return $this->prepareResponse(
            $this->request(
                $provider->requestSpec(
                    $provider->mapPairsToNativeSymbols($pairs)
                )
            )
        );
    }

    private function request(array $spec): array
    {
        $url = $spec['url'];

        if (!empty($spec['query'])) {
            $qs = http_build_query($spec['query']);
            $url .= (str_contains($url, '?')  ? '&' : '?') .$qs;
        }

        return match (strtoupper($spec['method'] ?? 'GET')) {
            'POST' => $this->http->post($url, $spec['body'] ?? [], $spec['headers'] ?? []),
            default => $this->http->get($url, $spec['headers'] ?? []),
        };
    }

    private function prepareResponse(array $response): array
    {
        $status = $response['statusCode'] ?? null;

        if ($status !== 200) {
            return [];
        }

        return json_decode($response['body'] ?? [], true);
    }
}
