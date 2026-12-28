<?php

declare(strict_types=1);

// Name: Asare Bright Asinor Mensah Jr.
// Student ID: 22483322
// Question 4

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    // __DIR__ keeps the output folder inside q4-abstraction.
    $folder = __DIR__ . '/output';
    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $path = "$folder/$basename.{$e->getFileExtension()}";
    file_put_contents($path, $e->export($rows));
    return $path;
}
