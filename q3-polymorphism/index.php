<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512 
// Question: 3 -Polymorphism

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

// Create payment objects
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

// Amount to pay
$amount = 200.00;
$totalFees = 0.0;

echo "ONLINE CHECKOUT SYSTEM\n";
echo "======================\n\n";

// Process each payment method
foreach ($payments as $payment) {
    echo checkout($payment, $amount);
    echo "----------------------\n";

    $totalFees += $payment->getFee($amount);
}

// Display total fees
echo "\nTOTAL OF ALL PAYMENT FEES: GHS "
    . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\nINVALID MOBILE MONEY TEST\n";
echo "-------------------------\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );

    echo checkout($invalidPayment, $amount);
} catch (InvalidArgumentException $error) {
    echo "Payment rejected: " . $error->getMessage() . "\n";
}
