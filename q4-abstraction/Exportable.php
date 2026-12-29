<?php
declare(strict_types=1);

// Name: Sarkodie Enoch Ofori
// Student ID: 22488969
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}