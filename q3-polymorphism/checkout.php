
<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

/**
 * @param PaymentMethod[] $methods
 * @return array{receipts: string[], totalFees: float, grandTotal: float}
 */
function runCheckout(array $methods, float $amount): array
{
    if ($amount <= 0.0) {
        throw new InvalidArgumentException('Checkout amount must be greater than 0.');
    }

    $receipts = [];
    $totalFees = 0.0;
    $grandTotal = 0.0;

    foreach ($methods as $method) {
        $fee = $method->calculateFee($amount);
        $totalFees += $fee;
        $grandTotal += ($amount + $fee);
        $receipts[] = $method->pay($amount);
    }

    return [
        'receipts' => $receipts,
        'totalFees' => round($totalFees, 2),
        'grandTotal' => round($grandTotal, 2),
    ];
}