<?php

namespace App\Provider;

use App\Entity\RatePair;
use InvalidArgumentException;

class BinanceProvider implements Provider
{

    public function code(): string
    {
        return 'binance';
    }

    public function baseUrl(): string
    {
        return 'https://api.binance.com';
    }

    /**
     * @param RatePair[] $pairs
     */
    public function mapPairsToNativeSymbols(array $pairs): array
    {
        return array_map(
            fn(RatePair $pair) => $this->pairToNative($pair),
            $pairs
        );
    }

    public function pairToNative(RatePair $pair): string
    {
        [$quote, $base] = explode('/', $pair->getPair());

        return strtoupper($base . $quote);
    }

    public function extractNativePrices(array $raw): array
    {
        $results = [];

        foreach ($raw as $item) {
            if (!isset($item['symbol']) || !isset($item['price'])) {
                continue;
            }

            $results[$item['symbol']] = 1 / $item['price'];
        }

        return $results;
    }

    public function requestSpec(array $nativeSymbols): array
    {
        if (empty($nativeSymbols)) {
            throw new InvalidArgumentException('Native Symbols should not be empty');
        }

        return [
            'method' => 'GET',
            'url' => $this->baseUrl() . '/api/v3/ticker/price',
            'query' => [
                'symbols' => json_encode(array_values($nativeSymbols), JSON_THROW_ON_ERROR),
            ]
        ];
    }

    public function normalizeToEurPerCoin(string $pair, string $nativeSymbol, string $nativePrice): string
    {
        return '';
    }

}
