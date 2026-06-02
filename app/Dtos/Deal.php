<?php

namespace App\Dtos;

readonly class Deal
{
    public function __construct(
        public string $name,
        public int $phoneSpecId,
        public float $monthlyPrice,
        public float $oneTimePrice,
        public int $durationInMonths,
        public string $url
    )
    {

    }

    public function getTotalPrice(): float
    {
        return $this->monthlyPrice * $this->durationInMonths + $this->oneTimePrice;
    }
}
