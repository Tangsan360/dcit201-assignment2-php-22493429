
<?php
declare(strict_types=1);

// Name: Kofi (replace with full name) | Student ID: 22493429 | Question 2

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        if ($this->storageGb <= 0) {
            throw new InvalidArgumentException('Storage size must be greater than 0 GB.');
        }
    }

    public function getStorageGb(): int
    {
        return $this->storageGb;
    }

    public function getDetailedSummary(): string
    {
        return parent::getDetailedSummary() . " | Storage: {$this->storageGb}GB";
    }
}