<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 3: Polymorphism (Checkout Payment Methods)

declare(strict_types=1);


class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}