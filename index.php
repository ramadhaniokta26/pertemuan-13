<?php

declare(strict_types=1);

require_once __DIR__ . '/Diskon.php';
require_once __DIR__ . '/DiskonPelajar.php';
require_once __DIR__ . '/DiskonMember.php';
require_once __DIR__ . '/TanpaDiskon.php';
require_once __DIR__ . '/Kasir.php';

$kasir = new Kasir();

// Pengujian sesuai skenario cek otomatis & kebutuhan tugas
echo "DiskonPelajar (100000): " . $kasir->bayar(100000, new DiskonPelajar()) . PHP_EOL;
echo "DiskonMember (100000): " . $kasir->bayar(100000, new DiskonMember()) . PHP_EOL;
echo "TanpaDiskon (100000): " . $kasir->bayar(100000, new TanpaDiskon()) . PHP_EOL;
