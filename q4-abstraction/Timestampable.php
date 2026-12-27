
<?php
declare(strict_types=1);

// Name: Kelvin Marfo (replace with full name) | Student ID: 22493429 | Question 4

trait Timestampable
{
    private ?string $generatedAt = null;

    public function touchTimestamp(): void
    {
        $this->generatedAt = gmdate('c');
    }

    public function getGeneratedAt(): ?string
    {
        return $this->generatedAt;
    }
}