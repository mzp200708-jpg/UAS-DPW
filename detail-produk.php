<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/includes/koneksi.php';

$id = $_GET['id'] ?? '';
$produkDetail = false;

if (is_string($id) && ctype_digit($id) && (int) $id > 0) {
    $stmt = $pdo->prepare('SELECT id, nama, kategori, harga, stok, status, gambar, deskripsi FROM produk WHERE id = :id');
    $stmt->execute(['id' => (int) $id]);
    $produkDetail = $stmt->fetch(PDO::FETCH_ASSOC);
}
$produkTidakDitemukan = !$produkDetail;

$pageTitle = 'Detail Produk - Amba Cafe Shop';
$pageStylesheets = ['detail-produk.css'];
$halaman_aktif = 'detail';
$navigationItems = [
  ['page' => 'beranda', 'href' => 'index.php', 'label' => 'Beranda'],
  ['page' => 'tentang', 'href' => 'tentang.php', 'label' => 'Tentang'],
  ['page' => 'kontak', 'href' => 'kontak.php', 'label' => 'Kontak'],
  ['page' => 'produk', 'href' => 'produk.php', 'label' => 'Produk'],
];
require __DIR__ . '/includes/header.php';
?>
  <?php require __DIR__ . '/includes/navigation.php'; ?>
  <main>
    <?php if ($produkTidakDitemukan): ?>
      <section class="item">
        <h1>Produk tidak ditemukan</h1>
        <p><a href="katalog.php">Kembali ke katalog</a></p>
      </section>
    <?php else: ?>
      <article class="item">
        <img src="<?= htmlspecialchars($produkDetail['gambar'] ?? '', ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($produkDetail['nama'], ENT_QUOTES, 'UTF-8') ?>">
        <h1><?= htmlspecialchars($produkDetail['nama'], ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Kategori: <?= htmlspecialchars($produkDetail['kategori'], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Harga: <?= htmlspecialchars(formatRupiah($produkDetail['harga']), ENT_QUOTES, 'UTF-8') ?></p>
        <p>Stok: <?= htmlspecialchars((string) $produkDetail['stok'], ENT_QUOTES, 'UTF-8') ?></p>
        <p>Status: <?= htmlspecialchars($produkDetail['status'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php if (!empty($produkDetail['deskripsi'])): ?>
          <p><?= htmlspecialchars($produkDetail['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
      </article>
    <?php endif; ?>
  </main>

      <?php
      require __DIR__ . '/includes/site-footer.php';
      ?>
      <?php
      $pageScripts = ['assets/js/main.js', 'custom-cursor/cursor-v3.js'];
      require __DIR__ . '/includes/footer.php';
      ?>