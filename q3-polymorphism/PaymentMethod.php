<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 3: Polymorphism (Checkout Payment Methods)

declare(strict_types=1);


interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}