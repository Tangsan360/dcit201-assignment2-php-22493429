
<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 4

interface Exportable
{
    /** @param array<int, array<string, mixed>> $rows */
    public function format(array $rows): string;

    public function export(array $rows, string $baseName): string;
}