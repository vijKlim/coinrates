<?php

namespace App\Provider;

use App\Exception\ProviderNotFound;

class ProviderRateAllocator
{
    /**
     * @var Provider[]
     */
    private array $providers = [];

    public function addProvider(Provider $provider): void
    {
        $this->providers[$provider->code()] = $provider;
    }

    public function getProvider(string $code): Provider
    {
        if (!isset($this->providers[$code])) {
            throw new ProviderNotFound($code);
        }

        return $this->providers[$code];
    }

    public function getAvailableProviders(): array
    {
        return array_keys($this->providers);
    }
}
