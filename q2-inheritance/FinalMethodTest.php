<?php
declare(strict_types=1);

// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 2: Final Method Demonstration

require_once 'Product.php';

class TestFoodItem extends Product
{
    public function getSku(): string
    {
        return "OVERRIDE";
    }
}
