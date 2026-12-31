<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/data-produk.php';
$pageTitle = 'Katalog - Amba Cafe Shop';
$pageStylesheets = ['katalog.css'];
$halaman_aktif = 'katalog';
$navigationItems = [
  ['page' => 'beranda', 'href' => 'index.php', 'label' => 'Beranda'],
  ['page' => 'tentang', 'href' => 'tentang.php', 'label' => 'Tentang'],
  ['page' => 'kontak', 'href' => 'kontak.php', 'label' => 'Kontak'],
  ['page' => 'produk', 'href' => 'produk.php', 'label' => 'Produk'],
];
require __DIR__ . '/includes/header.php';
?>
  <?php require __DIR__ . '/includes/navigation.php'; ?>

  <main class="katalog">
    <h1>Minuman dan Makanan</h1>

    <div class="kontrol">
      <input type="search" id="cari" placeholder="Cari menu..." aria-label="Cari menu">
      <select id="kategori" aria-label="Filter kategori">
        <option value="semua">Semua kategori</option>
        <option>Minuman</option>
        <option>Makanan</option>
      </select>
      <select id="urutan" aria-label="Urutkan harga">
        <option value="awal">Urutan awal</option>
        <option value="termurah">Harga termurah</option>
        <option value="termahal">Harga termahal</option>
      </select>
    </div>

    <p id="info-katalog" aria-live="polite"><?= count($produk) ?> menu ditampilkan</p>
    <div id="daftar-produk">
      <?php foreach ($produk as $item): ?>
        <article class="kartu-menu">
          <a href="detail-produk.php?id=<?= (int) $item['id'] ?>">
            <img src="<?= htmlspecialchars($item['gambar'] ?? '', ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
          </a>
          <span><?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?></span>
          <h3><?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p><?= htmlspecialchars(formatRupiah($item['harga']), ENT_QUOTES, 'UTF-8') ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </main>

  <?php require __DIR__ . '/includes/site-footer.php'; ?>

  <?php
  $pageScripts = ['assets/js/katalog-filter.js', 'assets/js/main.js', 'custom-cursor/cursor-v3.js'];
  require __DIR__ . '/includes/footer.php';
  ?>