<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 4

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
