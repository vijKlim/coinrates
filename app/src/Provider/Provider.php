<?php

namespace App\Provider;

use App\Entity\RatePair;

interface Provider
{
    public const NAMING_SUFFIX = 'Provider';

    public function code(): string;
    public function baseUrl(): string;
    public function mapPairsToNativeSymbols(array $pairs): array;
    public function pairToNative(RatePair $pair): string;
    public function extractNativePrices(array $raw): array;
    public function normalizeToEurPerCoin(string $pair, string $nativeSymbol, string $nativePrice): string;
    public function requestSpec(array $nativeSymbols): array;
}
