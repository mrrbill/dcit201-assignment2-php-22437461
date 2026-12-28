<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 3: Polymorphism

declare(strict_types=1);


require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";

// Checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . "\n"
        . "Amount: GHS " . number_format($amount, 2) . "\n"
        . "Fee: GHS " . number_format($fee, 2) . "\n"
        . "Total: GHS " . number_format($total, 2) . "\n";
}

echo "====================================\n";
echo "       CAMPUS ONLINE CHECKOUT\n";
echo "====================================\n\n";

// Create payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0;

// Process each payment
foreach ($payments as $payment) {

    echo checkout($payment, $amount);

    echo "------------------------------------\n";

    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "\n===== TOTAL FEES =====\n";

echo "Total Fees: GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\n===== INVALID MOBILE MONEY TEST =====\n";

try {

    $invalidPayment = new MobileMoney(
        Network::MTN,
        "123456"
    );

} catch (InvalidArgumentException $e) {

    echo "Error: " . $e->getMessage() . "\n";
}