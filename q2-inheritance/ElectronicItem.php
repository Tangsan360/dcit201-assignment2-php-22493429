
<?php
declare(strict_types=1);

// Name: Kofi (replace with full name) | Student ID: 22493429 | Question 2

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        if ($this->warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }
    }

    public function getWarrantyMonths(): int
    {
        return $this->warrantyMonths;
    }

    public function getDetailedSummary(): string
    {
        return $this->getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}