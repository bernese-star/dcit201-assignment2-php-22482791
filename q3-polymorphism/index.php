<?php
declare(strict_types=1);

// Name: Bernice Dwamena
// Student ID: 22482791
// Question 3: Polymorphism

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}
echo "Testing Payment Methods:" . PHP_EOL;

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4567123412349876"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.0) . PHP_EOL;

    $totalFees += $payment->getFee(200.0);
}

echo PHP_EOL;

echo "Total Fees: GHS " . number_format($totalFees, 2) . PHP_EOL;
echo PHP_EOL . "Testing invalid mobile money number:" . PHP_EOL;

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "241234567"
    );

    echo "Payment created successfully!" . PHP_EOL;

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
