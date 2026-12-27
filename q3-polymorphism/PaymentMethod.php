
<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 3

interface PaymentMethod
{
    public function getName(): string;

    public function calculateFee(float $amount): float;

    public function pay(float $amount): string;
}