<?php

declare(strict_types=1);

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private readonly Network $network,
        private readonly string $phoneNumber,
        private readonly float $feeRate = 0.015
    ) {}

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money (' . $this->phoneNumber . ')';
    }

    public function getFee(float $amount): float
    {
        return round($amount * $this->feeRate, 2);
    }
}
