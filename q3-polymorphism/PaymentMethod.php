<?php
declare(strict_types=1);

// Name: Sarkodie Enoch Ofori
// Student ID: 22488969
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}