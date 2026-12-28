<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 3: Polymorphism (Checkout Payment Methods)

declare(strict_types=1);


class CardPayment implements PaymentMethod
{
    private string $cardNumber;

    public function __construct(string $cardNumber)
    {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string
    {
        return "Card Payment (****" . substr($this->cardNumber, -4) . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}