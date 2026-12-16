<?php

declare(strict_types=1);

require_once __DIR__ . '/Diskon.php';

class DiskonPelajar implements Diskon
{
    public function hitung(float $total): float
    {
        return $total * 0.9;
    }
}
