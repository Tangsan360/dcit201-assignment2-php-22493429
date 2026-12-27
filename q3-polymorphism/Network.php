
<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 3

enum Network: string
{
    case MTN = 'MTN';
    case TELECEL = 'Telecel';
    case AIRTELTIGO = 'AirtelTigo';

    public function feeRate(): float
    {
        return match ($this) {
            self::MTN => 0.015,        // 1.5%
            self::TELECEL => 0.012,    // 1.2%
            self::AIRTELTIGO => 0.010, // 1.0%
        };
    }
}