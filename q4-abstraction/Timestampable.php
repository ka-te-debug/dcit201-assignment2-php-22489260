<?php declare(strict_types=1);

// Name: Kate Anane
// Student ID: 22489260
// Question: Q4 - Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
