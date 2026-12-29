<?php
declare(strict_types=1);

// Name: Bernice Dwamena
// Student ID: 22482791
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}