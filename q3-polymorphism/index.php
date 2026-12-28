<?php
declare(strict_types=1);

// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 3: Polymorphism - Testing Program

require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . "\n"
        . "Amount: GHS " . number_format($amount, 2) . "\n"
        . "Fee: GHS " . number_format($fee, 2) . "\n"
        . "Total: GHS " . number_format($total, 2) . "\n";
}

echo "===== QUESTION 3: POLYMORPHISM =====\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("Ghana Commercial Bank")
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";
    $totalFees += $payment->getFee($amount);
}

echo "===== PAYMENT SUMMARY =====\n";
echo "Total fees for all payment methods: GHS "
    . number_format($totalFees, 2) . "\n\n";

// Test invalid mobile money number
echo "===== INVALID MOBILE MONEY TEST =====\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo $invalidPayment->getName() . "\n";
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETE =====\n";

