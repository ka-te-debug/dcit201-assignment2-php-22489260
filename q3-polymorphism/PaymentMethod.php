<?php 
declare(strict_types=1);

// Name: Kate Anane
// Student ID: 22489260
// Question: Q3 - Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
