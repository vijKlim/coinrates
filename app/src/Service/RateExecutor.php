<?php

namespace App\Service;
use App\Entity\Rate;
use App\Entity\RatePair;
use App\Provider\ProviderRateAllocator;
use App\Provider\ProviderRateFetcher;
use DateTimeZone;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;


readonly class RateExecutor
{
    public function __construct(
        private EntityManagerInterface $em,
        private LoggerInterface        $logger,
        private ProviderRateAllocator  $providerRateAllocator,
        private ProviderRateFetcher    $fetcher,
    ) {
    }

    /**
     * @param RatePair[] $pairs
     * @throws TransportExceptionInterface
     * @throws Exception
     */
    public function execute(string $providerCode, array $pairs): void
    {
        $provider = $this->providerRateAllocator->getProvider($providerCode);

        $raw = $this->fetcher->fetch($provider, $pairs);
        $nativePrices = $provider->extractNativePrices($raw);
        $now = new \DateTimeImmutable('now', new DateTimeZone('UTC'));

        foreach ($pairs as $pair) {
            \assert($pair instanceof RatePair);

            $native = $provider->pairToNative($pair); // EUR/BTC -> BTCEUR
            $price = $nativePrices[$native] ?? null;

            if (null === $price) {
                $this->logger->warning("[RateExecutor] Not found price for {$pair->getPair()} (native: {$native})" );
                continue;
            }

            $rate = new Rate(
                ratePair: $pair,
                value: (string)$price,
                collectedAt: $now,
            );
            $this->em->persist($rate);
        }

        $this->em->flush();

        $this->logger->info("[RateExecutor] Saved prices " .count($pairs). " for provider {$providerCode}" );
    }
}
