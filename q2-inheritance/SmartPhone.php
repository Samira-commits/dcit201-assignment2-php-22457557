<?php
declare(strict_types=1);

// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 2: Inheritance - SmartPhone

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    protected function getAdditionalSummary(): string
    {
        return parent::getAdditionalSummary()
            . ", Storage: {$this->storageGB} GB";
    }
}
