<?php
declare(strict_types=1);

namespace App\Entity;

use App\Repository\RateRepository;
use DateTimeInterface;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RateRepository::class)]
#[ORM\Table(name: 'rates')]
#[ORM\UniqueConstraint(name: 'uniq_rate_pair_collect_at', columns: ['rate_pair_id', 'collected_at'])]
#[ORM\Index(name: 'idx_rate_pair_collect_at', columns: ['rate_pair_id', 'collected_at'])]
class Rate
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: RatePair::class)]
    #[ORM\JoinColumn(name: 'rate_pair_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private RatePair $ratePair;

    #[ORM\Column(type: 'decimal', precision: 24, scale: 12)]
    private string $value;

    #[ORM\Column(name: 'collected_at', type: 'datetime_immutable')]
    private DateTimeInterface $collectedAt;

    public function __construct(RatePair $ratePair, string $value, DateTimeInterface $collectedAt)
    {
        $this->ratePair = $ratePair;
        $this->value = $value;
        $this->collectedAt = $collectedAt;
    }
}
