<?php
require_once __DIR__ . '/includes/proteksi.php';
requireAdminSession();
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../data-produk.php';

$totalProdukStatement = $pdo->prepare('SELECT COUNT(*) FROM produk');
$totalProdukStatement->execute();
$total_produk = (int) $totalProdukStatement->fetchColumn();
$tersediaStatement = $pdo->prepare('SELECT COUNT(*) FROM produk WHERE status = :status');
$tersediaStatement->execute(['status' => 'Tersedia']);
$total_tersedia = (int) $tersediaStatement->fetchColumn();
$total_habis = count(array_filter($produk, static function ($item) {
    return $item['status'] === 'Habis';
}));

$pageTitle = 'Dashboard - Admin Amba Cafe Shop';
$pageStylesheets = ['dashboard.css'];
$pageHeadScripts = [[
    'src' => 'https://ajax.googleapis.com/ajax/libs/model-viewer/4.4.0/model-viewer.min.js',
    'type' => 'module',
]];
require __DIR__ . '/../includes/header.php';
?>
    <aside class="sidebar">
      <h2>Amba Cafe</h2>
      <p><?= htmlspecialchars($_SESSION['admin_nama'], ENT_QUOTES, 'UTF-8') ?></p>
      <nav>
        <a href="dashboard.php" class="aktif">Dashboard</a>
        <a href="produk.php">Produk</a>
        <a href="tambah-produk.php">Tambah Produk</a>
        <a href="edit-produk.php?id=1">Edit Produk</a>
        <a href="logout.php">Keluar</a>
      </nav>
    </aside>
    <model-viewer
      src="jane_doe_blender_release.glb"
      style="width: 100%; height: 100vh"
      camera-controls
    ></model-viewer>
    <main class="konten">
      <h1>Dashboard</h1>
      <section class="ringkasan">
        <div class="kartu">
          <h3>Total Produk</h3>
          <p><?= $total_produk ?></p>
        </div>
        <div class="kartu">
          <h3>Tersedia</h3>
          <p><?= $total_tersedia ?></p>
        </div>
        <div class="kartu">
          <h3>Habis</h3>
          <p><?= $total_habis ?></p>
        </div>
      </section>
      <div class="aksi">
       <a href="produk.php" class="btn-edit">Kelola Produk</a>
       <a href="tambah-produk.php" class="btn-tambah">+ Tambah Produk</a>
       <a href="edit-produk.php?id=1" class="btn-tambah">Edit Produk</a>
      </div>
    </main>
    <?php
    $pageScripts = ['../assets/js/admin.js', '../assets/js/main.js', '../custom-cursor/cursor-v3.js'];
    require __DIR__ . '/../includes/footer.php';
    ?>
