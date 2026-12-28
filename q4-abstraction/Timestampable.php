<?php
// Name: Enoch Bill Berko
// Student ID: 22437461
// Question 4: Abstraction (Report Exporters)

declare(strict_types=1);


trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}