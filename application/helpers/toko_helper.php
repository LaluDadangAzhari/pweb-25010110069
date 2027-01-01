<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Format harga, contoh: 1250000 menjadi "Rp 1.250.000"
function rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

// Alamat gambar produk. Kalau belum punya gambar, pakai gambar bawaan
function gambar_url($gambar)
{
    if ($gambar) {
        return base_url('assets/img/produk/' . $gambar);
    }

    return base_url('assets/img/default.svg');
}