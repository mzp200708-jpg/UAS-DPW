<?php
require_once __DIR__ . '/includes/proteksi.php';
requireAdminSession();

$requestMethod = $_SERVER['REQUEST_METHOD'];
if ($requestMethod === 'GET') {
    $getId = $_GET['id'] ?? null;
    if (!is_string($getId) || !ctype_digit($getId) || (int) $getId < 1) {
        header('Location: produk.php');
        exit;
    }
}

require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../includes/koneksi.php';

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($requestMethod !== 'GET' && $requestMethod !== 'POST') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit;
}

$idRaw = $requestMethod === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null);
$id = is_string($idRaw) && ctype_digit($idRaw) && (int) $idRaw > 0
    ? (int) $idRaw
    : null;
$error = [];
$item = null;
$lookupFailed = false;
$updateRequested = false;
$values = [
    'nama' => '',
    'kategori' => 'Minuman',
    'harga' => '',
    'stok' => '',
    'status' => 'Tersedia',
    'gambar' => '',
    'deskripsi' => '',
    'tagline' => '',
];
$textLength = static function (string $value): int {
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    $length = preg_match_all('/./us', $value);
    return $length === false ? PHP_INT_MAX : $length;
};
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

if ($requestMethod === 'POST' && $id !== null) {
    foreach ($values as $key => $default) {
        $postedValue = $_POST[$key] ?? $default;
        $values[$key] = is_string($postedValue) ? $postedValue : $default;
    }

    $values['nama'] = trim($values['nama']);
    $values['gambar'] = trim($values['gambar']);
    $values['deskripsi'] = trim($values['deskripsi']);
    $values['tagline'] = trim($values['tagline']);
    $harga = filter_var($values['harga'], FILTER_VALIDATE_INT);
    $stok = filter_var($values['stok'], FILTER_VALIDATE_INT);
    $token = $_POST['csrf_token'] ?? null;

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $error[] = 'Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.';
    }
    if ($textLength($values['nama']) < 3 || $textLength($values['nama']) > 100) {
        $error[] = 'Nama produk harus terdiri dari 3 sampai 100 karakter.';
    }
    if (!in_array($values['kategori'], ['Minuman', 'Makanan'], true)) {
        $error[] = 'Kategori produk tidak valid.';
    }
    if ($harga === false || $harga <= 0) {
        $error[] = 'Harga harus berupa bilangan bulat lebih besar dari 0.';
    }
    if ($stok === false || $stok < 0) {
        $error[] = 'Stok harus berupa bilangan bulat minimal 0.';
    }
    if (!in_array($values['status'], ['Tersedia', 'Habis'], true)) {
        $error[] = 'Status produk tidak valid.';
    }
    if ($values['gambar'] !== ''
        && (filter_var($values['gambar'], FILTER_VALIDATE_URL) === false
            || $textLength($values['gambar']) > 500)) {
        $error[] = 'URL gambar harus valid dan maksimal 500 karakter.';
    }
    if ($textLength($values['tagline']) > 255) {
        $error[] = 'Tagline maksimal 255 karakter.';
    }

    if ($error === []) {
        try {
            $update = $pdo->prepare(
                'UPDATE produk
                 SET nama = :nama, kategori = :kategori, harga = :harga, stok = :stok,
                     status = :status, gambar = :gambar, deskripsi = :deskripsi, tagline = :tagline
                 WHERE id = :id'
            );
            $update->execute([
                'nama' => $values['nama'],
                'kategori' => $values['kategori'],
                'harga' => $harga,
                'stok' => $stok,
                'status' => $values['status'],
                'gambar' => $values['gambar'] === '' ? null : $values['gambar'],
                'deskripsi' => $values['deskripsi'] === '' ? null : $values['deskripsi'],
                'tagline' => $values['tagline'] === '' ? null : $values['tagline'],
                'id' => $id,
            ]);
            $updateRequested = true;
        } catch (PDOException $exception) {
            error_log('Gagal memperbarui produk: ' . $exception->getMessage());
            $error[] = 'Produk gagal diperbarui. Silakan coba lagi.';
            $lookupFailed = true;
        }
    }
}

if ($id !== null && !$lookupFailed) {
    try {
        $select = $pdo->prepare(
            'SELECT id, nama, kategori, harga, stok, status, gambar, deskripsi, tagline
             FROM produk WHERE id = :id'
        );
        $select->execute(['id' => $id]);
        $item = $select->fetch();
    } catch (PDOException $exception) {
        error_log('Gagal mencari produk untuk edit: ' . $exception->getMessage());
        $error[] = 'Data produk gagal dimuat. Silakan coba lagi.';
        $lookupFailed = true;
    }
}

if ($updateRequested && is_array($item)) {
    header('Location: produk.php?sukses=edit');
    exit;
}
if ($requestMethod === 'POST' && $lookupFailed && $id !== null) {
    $item = ['id' => $id];
}

$pageTitle = 'Edit Produk - Admin Amba Cafe Shop';
$pageStylesheets = ['edit-produk.css'];
require __DIR__ . '/../includes/header.php';
?>
    <aside class="sidebar">
      <h2>Amba Cafe</h2>
      <p><?= htmlspecialchars($_SESSION['admin_nama'], ENT_QUOTES, 'UTF-8') ?></p>
      <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="produk.php">Produk</a>
        <a href="tambah-produk.php">Tambah Produk</a>
        <a href="edit-produk.php?id=1" class="aktif">Edit Produk</a>
        <a href="logout.php">Keluar</a>
      </nav>
    </aside>

    <main class="konten">
      <h1>Edit Produk</h1>
      <?php if ($error !== []): ?>
        <div role="alert">
          <?php foreach ($error as $message): ?>
            <p><?= $escape($message) ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <?php if (($item === false || $item === null) && !$lookupFailed): ?>
        <p>Produk tidak ditemukan.</p>
        <a href="produk.php">Kembali ke daftar produk</a>
      <?php elseif ($lookupFailed && $requestMethod === 'GET'): ?>
        <a href="produk.php">Kembali ke daftar produk</a>
      <?php else: ?>
        <?php
        $formValues = $requestMethod === 'POST' ? $values : $item;
        ?>
        <form method="post">
          <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
          <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
          <label for="nama">Nama Produk</label>
          <input type="text" id="nama" name="nama" value="<?= $escape($formValues['nama'] ?? '') ?>" required>

          <label for="kategori">Kategori</label>
          <select id="kategori" name="kategori">
            <option value="Minuman"<?= ($formValues['kategori'] ?? '') === 'Minuman' ? ' selected' : '' ?>>Minuman</option>
            <option value="Makanan"<?= ($formValues['kategori'] ?? '') === 'Makanan' ? ' selected' : '' ?>>Makanan</option>
          </select>

          <label for="harga">Harga (Rp)</label>
          <input type="number" id="harga" name="harga" min="1" value="<?= $escape($formValues['harga'] ?? '') ?>" required>

          <label for="stok">Stok</label>
          <input type="number" id="stok" name="stok" min="0" value="<?= $escape($formValues['stok'] ?? '') ?>" required>

          <label for="status">Status</label>
          <select id="status" name="status">
            <option value="Tersedia"<?= ($formValues['status'] ?? '') === 'Tersedia' ? ' selected' : '' ?>>Tersedia</option>
            <option value="Habis"<?= ($formValues['status'] ?? '') === 'Habis' ? ' selected' : '' ?>>Habis</option>
          </select>

          <label for="gambar">URL Gambar Produk</label>
          <input type="url" id="gambar" name="gambar" value="<?= $escape($formValues['gambar'] ?? '') ?>">

          <label for="deskripsi">Deskripsi</label>
          <textarea id="deskripsi" name="deskripsi" rows="4"><?= $escape($formValues['deskripsi'] ?? '') ?></textarea>

          <label for="tagline">Tagline</label>
          <input type="text" id="tagline" name="tagline" value="<?= $escape($formValues['tagline'] ?? '') ?>">

          <button type="submit">Simpan Perubahan</button>
          <a href="produk.php">Batal</a>
        </form>
      <?php endif; ?>
    </main>
    <?php
    $pageScripts = ['../assets/js/admin.js', '../assets/js/main.js', '../custom-cursor/cursor-v3.js'];
    require __DIR__ . '/../includes/footer.php';
    ?>
