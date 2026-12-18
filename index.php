<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

$buku = new Buku('Pemrograman Berorientasi Objek PHP 8');
$anggota = new Anggota('Ichvan Khomara Muchtarom');
$layanan = new Peminjaman();

echo $layanan->pinjam($anggota, $buku) . "\n";