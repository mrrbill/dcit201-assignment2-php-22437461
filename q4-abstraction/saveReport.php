<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);


function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    if (!is_dir("output")) {
        mkdir("output", 0777, true);
    }

    $filePath = "output/" . $basename . "." . $e->getFileExtension();

    $result = file_put_contents($filePath, $e->export($rows));

    if ($result === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}