<?php
require_once __DIR__ . '/includes/proteksi.php';
requireAdminSession(true);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}

$token = $_POST['csrf_token'] ?? null;
if (!isset($_SESSION['csrf_token']) || !is_string($token)
    || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(403);
    exit;
}

$idRaw = $_POST['id'] ?? null;
if (!is_string($idRaw) || !ctype_digit($idRaw) || (int) $idRaw < 1) {
    http_response_code(400);
    exit;
}

require_once __DIR__ . '/../includes/koneksi.php';

try {
    $delete = $pdo->prepare('DELETE FROM produk WHERE id = :id');
    $delete->execute(['id' => (int) $idRaw]);

    if ($delete->rowCount() === 0) {
        header('Location: produk.php?sukses=gagal-hapus');
        exit;
    }

    header('Location: produk.php?sukses=hapus');
    exit;
} catch (PDOException $exception) {
    error_log('Gagal menghapus produk: ' . $exception->getMessage());
    header('Location: produk.php?sukses=gagal-hapus');
    exit;
}
