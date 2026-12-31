<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/data-produk.php';
$pageTitle = 'Amba Cafe Shop';
$pageStylesheets = ['index.css'];
$halaman_aktif = 'beranda';
$navigationItems = [
  ['page' => 'beranda', 'href' => 'index.php', 'label' => 'Beranda'],
  ['page' => 'katalog', 'href' => 'katalog.php', 'label' => 'Katalog'],
  ['page' => 'produk', 'href' => 'produk.php', 'label' => 'Produk'],
  ['page' => 'tentang', 'href' => 'tentang.php', 'label' => 'Tentang'],
];
require __DIR__ . '/includes/header.php';
?>

  <header class="atas">
    <h1>Amba Cafe Shop</h1>
    <?php require __DIR__ . '/includes/navigation.php'; ?>
  </header>

  <main id="konten-utama">
    <div class="page-wrapper">

      <!-- JUDUL -->
      <div class="judul">
        <h1>Our<br>Menu</h1>
        <h2>Amba <span>Cafe</span></h2>
      </div>

      <!-- DAFTAR MENU -->
      <article>
        <div class="menu">
          <?php foreach ($produk as $item): ?>
            <div class="item">
              <a href="detail-produk.php?id=<?= (int) $item['id'] ?>">
                <img src="<?= htmlspecialchars($item['gambar'] ?? '', ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?>">
              </a>
              <h3><?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p><?= htmlspecialchars(formatRupiah($item['harga']), ENT_QUOTES, 'UTF-8') ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </article>

      <div class="button-container">
        <a href="katalog.php" class="btn-pink">Amba Coffee Shop</a>
      </div>

    </div>
  </main>

  <?php
  $footerLinks = [
    ['href' => 'mailto:Ambacafeshop@gmail.com', 'label' => 'Ambacafeshop@gmail.com'],
    ['href' => 'tel:+628119001234', 'label' => '0811 900 1234'],
  ];
  $footerCopyright = 'Amba Coffee Shop';
  require __DIR__ . '/includes/site-footer.php';
  ?>

  <?php
  $pageScripts = ['index.js', 'assets/js/main.js', 'custom-cursor/cursor-v3.js'];
  require __DIR__ . '/includes/footer.php';
  ?>