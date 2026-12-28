<?php

declare(strict_types=1);


// Name: Jonathan Kwaku Boye Yonnison
// Student ID: 22475512 
// Question: 3 -Polymorphism


interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
