<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
