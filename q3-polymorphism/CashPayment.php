<?php
declare(strict_types=1);

// Name: Sarkodie Enoch Ofori
// Student ID: 22488969
// Question 3: Polymorphism

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.00;
    }
}