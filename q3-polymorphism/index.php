<?php
declare(strict_types=1);

// Name: Sarkodie Enoch Ofori
// Student ID: 22488969
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    if ($amount <= 0) {
        throw new InvalidArgumentException("Amount must be greater than zero.");
    }

    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Payment Method: %s\nAmount: GHS %.2f\nFee: GHS %.2f\nTotal: GHS %.2f\n",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "===== CAMPUS SHOP CHECKOUT =====\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);
    echo "-------------------------\n";
}

echo "\n===== INVALID PHONE TEST =====\n";

try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

echo "\n===== TEST COMPLETE =====\n";