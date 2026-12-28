<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 3

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    // The fee is flat, so the amount does not affect it.
    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
