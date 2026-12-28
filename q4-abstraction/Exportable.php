<?php
declare(strict_types=1);

// Name: ADAMS SAMIRA
// Student ID: 22457557
// Question 4: Abstraction - Exportable Interface

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
