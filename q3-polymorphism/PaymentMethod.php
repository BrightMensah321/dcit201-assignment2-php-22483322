<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
