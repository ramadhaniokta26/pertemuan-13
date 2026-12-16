<?php

declare(strict_types=1);

require_once __DIR__ . '/Diskon.php';

class DiskonMember implements Diskon
{
    private float $potongan;

    public function __construct(float $potongan = 5000.0)
    {
        $this->potongan = $potongan;
    }

    public function hitung(float $total): float
    {
        $hasil = $total - $this->potongan;
        return $hasil > 0.0 ? $hasil : 0.0;
    }
}
