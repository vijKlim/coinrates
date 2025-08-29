<?php

namespace App\Entity;

use DateTimeInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'rate_pairs')]
#[ORM\UniqueConstraint(name: 'uniq_pair_provider', columns: ['pair', 'provider'])]
class RatePair
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 16)]
    private string $pair;

    #[ORM\Column(type: 'string', length: 32)]
    private string $provider;

    #[ORM\Column(type: 'boolean')]
    private bool $enabled = true;

    #[ORM\Column(name: 'collected_at', type: 'datetime_immutable', nullable: true)]
    private ?DateTimeInterface $lastFetchedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPair(): string
    {
        return $this->pair;
    }

    public function setPair(string $pair): void
    {
        $this->pair = $pair;
    }

    public function getProvider(): string
    {
        return $this->provider;
    }

    public function setProvider(string $provider): void
    {
        $this->provider = $provider;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function setEnabled(bool $enabled): void
    {
        $this->enabled = $enabled;
    }

    public function getLastFetchedAt(): ?DateTimeInterface
    {
        return $this->lastFetchedAt;
    }

    public function setLastFetchedAt(?DateTimeInterface $lastFetchedAt): void
    {
        $this->lastFetchedAt = $lastFetchedAt;
    }

    public function getBaseCurrency(): string
    {
        return strtoupper(explode('/', $this->pair)[0]);
    }

    public function getQuoteCurrency(): string
    {
        return strtoupper(explode('/', $this->pair)[1]);
    }
}
