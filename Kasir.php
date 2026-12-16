<?php

declare(strict_types=1);

require_once __DIR__ . '/Diskon.php';

class Kasir
{
    public function bayar(float $total, Diskon $d): float
    {
        return $d->hitung($total);
    }
}
