<?php

require_once __DIR__ . '/includes/koneksi.php';

$stmt = $pdo->prepare('SELECT id, nama, kategori, harga, stok, status, gambar, tagline FROM produk ORDER BY id');
$stmt->execute();
$produk = $stmt->fetchAll(PDO::FETCH_ASSOC);
