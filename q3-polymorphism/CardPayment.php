
<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $last4;
    private float $feeRate;

    public function __construct(
        string $cardNumber,
        private string $brand = 'Card',
        float $feeRate = 0.025
    ) {
        $digits = preg_replace('/\D/', '', $cardNumber) ?? '';
        if (strlen($digits) < 12 || strlen($digits) > 19) {
            throw new InvalidArgumentException('Card number must have between 12 and 19 digits.');
        }

        if ($feeRate < 0.0 || $feeRate > 1.0) {
            throw new InvalidArgumentException('Card fee rate must be between 0.0 and 1.0.');
        }

        $this->last4 = substr($digits, -4);
        $this->brand = trim($brand) !== '' ? trim($brand) : 'Card';
        $this->feeRate = $feeRate;
    }

    public function getLast4(): string
    {
        return $this->last4;
    }

    public function getName(): string
    {
        return "{$this->brand} ending in {$this->last4}";
    }

    public function calculateFee(float $amount): float
    {
        return round($amount * $this->feeRate, 2);
    }

    public function pay(float $amount): string
    {
        $fee = $this->calculateFee($amount);
        $total = $amount + $fee;

        return sprintf(
            'Paid GHS %s via %s | Fee: GHS %s | Total: GHS %s',
            number_format($amount, 2),
            $this->getName(),
            number_format($fee, 2),
            number_format($total, 2)
        );
    }
}