<?php

namespace App\DTO\Request;

use Symfony\Component\Validator\Constraints as Assert;

class RateQuery
{
    public function __construct(
        #[Assert\NotBlank]
        public readonly string $pair,
        #[Assert\Date]
        public readonly ?string $date = null
    ) {
    }
}
