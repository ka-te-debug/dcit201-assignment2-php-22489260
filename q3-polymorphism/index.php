<?php declare(strict_types=1);
// Name: Kate Anane
// Student ID: 22489260
// Question: Q3 - Polymorphism

require_once 'PaymentMethod.php';
require_once 'Network.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Payment: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "===== ONLINE CHECKOUT SYSTEM =====\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . PHP_EOL;

    $totalFees += $payment->getFee($amount);
}

echo "\nTotal fees collected: GHS " .
    number_format($totalFees, 2) . PHP_EOL;

// Test invalid mobile money phone number
echo "\n===== INVALID PHONE NUMBER TEST =====\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo checkout($invalidPayment, $amount);
} catch (InvalidArgumentException $e) {
    echo "Error caught: " . $e->getMessage() . PHP_EOL;
}
