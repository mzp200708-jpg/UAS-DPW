<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/data-produk.php';
$pageTitle = 'Produk - Amba Cafe Shop';
$pageLanguage = 'id';
$pageStylesheets = ['produk.css'];
$halaman_aktif = 'produk';
$navigationItems = [
  ['page' => 'beranda', 'href' => 'index.php', 'label' => 'Beranda'],
  ['page' => 'katalog', 'href' => 'katalog.php', 'label' => 'Katalog'],
  ['page' => 'tentang', 'href' => 'tentang.php', 'label' => 'Tentang'],
  ['page' => 'kontak', 'href' => 'kontak.php', 'label' => 'Kontak'],
];
require __DIR__ . '/includes/header.php';
?>
    <script src="produk.js"></script>
<header><h1>Amba Coffe Shop</h1></header>
    <?php require __DIR__ . '/includes/navigation.php'; ?>
<main id="konten-utama">
<article>
  <h2>Semua Menu</h2>
</article>
</main>


  <div class="menu">
    <?php foreach ($produk as $item): ?>
      <article class="item">
        <a href="detail-produk.php?id=<?= (int) $item['id'] ?>">
          <img src="<?= htmlspecialchars($item['gambar'] ?? '', ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?>">
        </a>
        <div class="item-info">
          <?php if (in_array($item['nama'], ['Latte', 'Beef Yoshinoya Rice'], true)): ?>
            <span class="badge-produk">BEST SELLER</span>
          <?php endif; ?>
          <h3><?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p class="tagline"><?= htmlspecialchars($item['tagline'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
          <p><?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?></p>
          <p class="harga"><?= htmlspecialchars(formatRupiah($item['harga']), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="quantity">
          <button type="button" aria-label="Kurangi jumlah">&minus;</button>
          <span>0</span>
          <button type="button" aria-label="Tambah jumlah">+</button>
        </div>
        <button type="button" class="btn-pesan">Pesan</button>
      </article>
    <?php endforeach; ?>
  </div>


<!-- RINGKASAN DAN PEMBAYARAN -->
 
<section id="ringkasan-belanja">
    <h2>Ringkasan Belanja</h2>

    <div id="daftar-subtotal">
        <p>Belum ada produk yang dipilih.</p>
    </div>

    <div class="total-belanja">
        <strong>Total Belanja:</strong>
        <strong id="total-belanja">Rp 0</strong>
    </div>

    <div class="pembayaran">
        <label for="uang-pembayaran">Uang Pembayaran (Rp)</label>
        <input
            type="number"
            id="uang-pembayaran"
            min="0"
            placeholder="Masukkan nominal pembayaran"
        >

        <button type="button" id="btn-bayar">
            Bayar
        </button>

        <p id="status-pembayaran" aria-live="polite"></p>

        <div id="hasil-kembalian" hidden>
            <strong>Kembalian:</strong>
            <span id="jumlah-kembalian">Rp 0</span>
        </div>
    </div>
</section>


 


<form action="#" method="get">
  <fieldset>
    <legend>Data pemesan</legend>
    <label for="nama">Nama lengkap</label>
    <input type="text" id="nama" name="nama" required>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>
    <label for="telepon">Nomor WhatsApp</label>
    <input type="tel" id="telepon" name="telepon" pattern="08[0-9]{8,11}"
           title="Nomor harus diawali 08, diikuti 8 sampai 11 digit angka">
    <label for="pesanan">Yang dipesan</label>
    <input type="text" id="pesanan" name="pesanan" required>
  </fieldset>
  <button type="submit">Kirim</button>
</form>

<?php
$footerElementId = 'kontak';
$footerLinks = [
  ['href' => 'https://www.instagram.com/', 'label' => 'Instagram', 'target' => '_blank', 'rel' => 'noopener noreferrer'],
  ['href' => 'tel:+62811900123', 'label' => '0811 900 1234'],
];
$footerCopyright = 'Amba Coffe Shop';
require __DIR__ . '/includes/site-footer.php';
?>
  <?php
  $pageScripts = ['assets/js/main.js', 'custom-cursor/cursor-v3.js'];
  require __DIR__ . '/includes/footer.php';
  ?>

