<?php
// Name: Sarkodie Enoch Ofori
// Student ID: 22488969
// Question 2: Inheritance

declare(strict_types=1);

require_once 'Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException("Warranty cannot be negative.");
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: " . $this->warrantyMonths . " months";
    }
}