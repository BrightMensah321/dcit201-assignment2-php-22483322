<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
