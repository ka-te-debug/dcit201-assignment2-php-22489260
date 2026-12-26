Name: kate Anane
Student ID: 22489260
Question: Q2 - Inheritance

<?php

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Storage: " . $this->storageGB . "GB";
    }
}
