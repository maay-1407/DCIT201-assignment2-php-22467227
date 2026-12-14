<?php

declare(strict_types=1);

class CardPayment implements PaymentMethod
{
    public function __construct(
        private readonly string $brand,
        private readonly string $last4,
        private readonly float $feeRate = 0.025
    ) {}

    public function getName(): string
    {
        return $this->brand . ' ending in ' . $this->last4;
    }

    public function getFee(float $amount): float
    {
        return round($amount * $this->feeRate, 2);
    }
}
