<?php
// Name: Sarkodie Enoch Ofori
// Student ID: 22488969
// Question 2: Inheritance

declare(strict_types=1);

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        protected int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        if ($storageGB <= 0) {
            throw new InvalidArgumentException("Storage must be greater than zero.");
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: " . $this->storageGB . "GB";
    }
}