<?php

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';

function processCheckout(PaymentMethod $method, float $amount): void
{
    $fee = $method->getFee($amount);
    $total = round($amount + $fee, 2);

    echo 'Method: ' . $method->getName() . PHP_EOL;
    echo 'Amount: GHS ' . number_format($amount, 2) . PHP_EOL;
    echo 'Fee: GHS ' . number_format($fee, 2) . PHP_EOL;
    echo 'Total: GHS ' . number_format($total, 2) . PHP_EOL;
    echo str_repeat('-', 32) . PHP_EOL;
}

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('Visa', '4242'),
];

foreach ($payments as $payment) {
    processCheckout($payment, 250.00);
}