<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512
// Question: 2 - Inheritance
class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $expiryDate
        );

        if ($date === false || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException(
                "Expiry date must use Y-m-d format."
            );
        }

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    protected function getAdditionalDetails(): string
    {
        return " | Expiry Date: " . $this->expiryDate;
    }
}
