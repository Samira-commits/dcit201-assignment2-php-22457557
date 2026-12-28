<?php
declare(strict_types=1);

// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 4: Abstraction - Timestampable Trait

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}
