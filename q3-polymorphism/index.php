<?php
declare(strict_types=1);

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Amount: GH₵" . number_format($amount, 2)
        . " | Method: " . $method->getName()
        . " | Fee: GH₵" . number_format($fee, 2)
        . " | Total: GH₵" . number_format($total, 2);
}

echo "===== CAMPUS SHOP PAYMENT SYSTEM =====\n\n";

$amount = 200.00;

// Create payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

// Test each payment method
$totalFees = 0.00;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

echo "\nTotal Fees: GH₵" . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\nTesting invalid phone number:\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo "Invalid payment accepted.\n";
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}
