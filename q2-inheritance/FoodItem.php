
<?php
declare(strict_types=1);

// Name: Kofi (replace with full name) | Student ID: 22493429 | Question 2

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTimeImmutable::createFromFormat('Y-m-d', $expiryDate);
        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must be in Y-m-d format.');
        }

        $this->expiryDate = $expiryDate;
    }

    public function getExpiryDate(): string
    {
        return $this->expiryDate;
    }

    public function isExpired(string $today): bool
    {
        $todayDate = DateTimeImmutable::createFromFormat('Y-m-d', $today);
        if ($todayDate === false || $todayDate->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException('Today date must be in Y-m-d format.');
        }

        return $this->expiryDate < $today;
    }

    public function getDetailedSummary(): string
    {
        return $this->getSummary() . " | Expires: {$this->expiryDate}";
    }
}