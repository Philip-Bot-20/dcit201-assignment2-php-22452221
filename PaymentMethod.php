<?php
// Name: Philip Botchway | Student ID: 22452221 | Question 3

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
