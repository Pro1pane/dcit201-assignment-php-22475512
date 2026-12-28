<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512
// Question: 2 - Inheritance
class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        $this->warrantyMonths = $warrantyMonths;
    }

    protected function getAdditionalDetails(): string
    {
        return " | Warranty: " . $this->warrantyMonths . " months";
    }
}
