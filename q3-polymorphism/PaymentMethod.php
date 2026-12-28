<?php
declare(strict_types=1);

// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 3: Polymorphism - PaymentMethod Interface

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
