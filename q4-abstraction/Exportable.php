<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);


interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}