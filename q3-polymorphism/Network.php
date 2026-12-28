<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 3: Polymorphism (Checkout Payment Methods)

declare(strict_types=1);


enum Network: string
{
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}