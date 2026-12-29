<?php
declare(strict_types=1);

// Name: Bernice Dwamena
// Student ID: 22482791
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}