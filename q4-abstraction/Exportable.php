<?php declare(strict_types=1);

// Name: Kate Anane
// Student ID: 22489260
// Question: Q4 - Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
