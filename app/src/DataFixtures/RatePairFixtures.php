<?php

namespace App\DataFixtures;

use App\Entity\RatePair;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class RatePairFixtures extends Fixture
{

    public function load(ObjectManager $manager): void
    {
        $pairs = [
            'EUR/BTC',
            'EUR/ETH',
            'EUR/LTC',
        ];

        foreach ($pairs as $pair) {
            $ratePair = new RatePair();
            $ratePair->setPair($pair);
            $ratePair->setProvider('binance');
            $ratePair->setEnabled(true);
            $ratePair->setLastFetchedAt(null);
            $manager->persist($ratePair);
        }

        $manager->flush();
    }
}
