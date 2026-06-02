<?php

namespace App\Dtos;

class DealCollection
{
    /** @var Deal[] */
    private array $deals;

    private function __construct(array $deals)
    {
        usort($deals, fn(Deal $dealA, Deal $dealB) => $dealA->getTotalPrice() <=> $dealB->getTotalPrice());
        $this->deals = $deals;
    }

    /** @param Deal[] $deals */
    public static function createFromArray(array $deals): self
    {
        return new self($deals);
    }

    public function getBestDeal(): Deal
    {
        $bestDeal = reset($this->deals);
        if ($bestDeal === false) {
            throw new \Exception('Unable to find best deal');
        }
        return $bestDeal;
    }
}
