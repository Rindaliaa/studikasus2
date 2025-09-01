<?php
// Sistem Kasir Toko Buku Online "Cahaya Ilmu"

// --- Variabel ---
$nama_pelanggan = "Budi Santoso";
$judul_buku = "Dasar-Dasar Pemrograman Web";
$jumlah_buku = 2;
$harga_satuan = 85000;
$is_member = true; // true = pelanggan adalah member

// --- Fungsi ---
function hitungTotal($jumlah_buku, $harga_satuan) {
    return $jumlah_buku * $harga_satuan;
}

function cetakStruk($nama, $judul, $jumlah, $harga, $total_awal, $diskon, $total_akhir) {
    echo "<h2 style='text-align:center;'>CAHAYA ILMU</h2>";
    echo "<hr>";
    echo "Nama Pelanggan : $nama <br>";
    echo "Judul Buku     : $judul <br>";
    echo "Jumlah Buku    : $jumlah <br>";
    echo "Harga Satuan   : Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "<hr>";
    echo "Total Awal     : Rp " . number_format($total_awal, 0, ',', '.') . "<br>";
    echo "Total Bayar    : Rp " . number_format($total_akhir, 0, ',', '.') . "<br>";
    echo "<hr>";
    echo "<p style='text-align:center;'>Terima kasih sudah berbelanja!</p>";
}

// --- Proses ---
$total_harga_awal = hitungTotal($jumlah_buku, $harga_satuan);
$total_bayar = $total_harga_awal - $diskon;

// --- Cetak Struk ---
cetakStruk($nama_pelanggan, $judul_buku, $jumlah_buku, $harga_satuan, $total_harga_awal, $diskon, $total_bayar);
?>