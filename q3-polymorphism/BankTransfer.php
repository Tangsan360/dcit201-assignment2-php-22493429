
<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 3

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    private string $accountNumber;

    public function __construct(
        private string $bankName,
        string $accountNumber,
        private float $flatFee = 5.00
    ) {
        $bank = trim($bankName);
        if ($bank === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }

        $digits = preg_replace('/\D/', '', $accountNumber) ?? '';
        if (strlen($digits) < 8 || strlen($digits) > 20) {
            throw new InvalidArgumentException('Account number must be between 8 and 20 digits.');
        }

        if ($this->flatFee < 0.0) {
            throw new InvalidArgumentException('Flat fee cannot be negative.');
        }

        $this->bankName = $bank;
        $this->accountNumber = $digits;
    }

    public function getName(): string
    {
        $masked = str_repeat('*', max(0, strlen($this->accountNumber) - 4)) . substr($this->accountNumber, -4);
        return "Bank Transfer ({$this->bankName} - {$masked})";
    }

    public function calculateFee(float $amount): float
    {
        return round($this->flatFee, 2);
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