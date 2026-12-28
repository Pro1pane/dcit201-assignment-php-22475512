<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512 
// Question: 1 -Polymorphism


class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
