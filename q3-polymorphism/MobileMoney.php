

<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 3

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        public readonly Network $network,
        private string $phoneNumber
    ) {
        $normalized = preg_replace('/\s+/', '', $phoneNumber) ?? '';
        if (preg_match('/^0(20|23|24|25|26|27|28|50|54|55|56|57|59)\d{7}$/', $normalized) !== 1) {
            throw new InvalidArgumentException("Invalid Ghana mobile money number: {$phoneNumber}");
        }

        $this->phoneNumber = $normalized;
    }

    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value})";
    }

    public function calculateFee(float $amount): float
    {
        return round($amount * $this->network->feeRate(), 2);
    }

    public function pay(float $amount): string
    {
        $fee = $this->calculateFee($amount);
        $total = $amount + $fee;

        return sprintf(
            'Paid GHS %s via %s [%s] | Fee: GHS %s | Total: GHS %s',
            number_format($amount, 2),
            $this->network->value,
            $this->phoneNumber,
            number_format($fee, 2),
            number_format($total, 2)
        );
    }
}