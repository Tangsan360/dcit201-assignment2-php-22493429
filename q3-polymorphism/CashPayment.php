

<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function calculateFee(float $amount): float
    {
        return 0.0;
    }

    public function pay(float $amount): string
    {
        return sprintf('Paid GHS %s in cash (Fee: GHS 0.00).', number_format($amount, 2));
    }
}