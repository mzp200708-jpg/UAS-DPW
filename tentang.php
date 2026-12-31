<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Tentang Kami';
$pageStylesheets = ['tentang.css'];
$halaman_aktif = 'tentang';
$navigationItems = [
  ['page' => 'beranda', 'href' => 'index.php', 'label' => 'Beranda'],
  ['page' => 'katalog', 'href' => 'katalog.php', 'label' => 'Katalog'],
  ['page' => 'kontak', 'href' => 'kontak.php', 'label' => 'Kontak'],
  ['page' => 'produk', 'href' => 'produk.php', 'label' => 'Produk'],
];
require __DIR__ . '/includes/header.php';
?>
    <!-- Navbar -->
    <?php require __DIR__ . '/includes/navigation.php'; ?>

    <!-- Konten Tentang -->
    <main class="tentang">
      <h1>Tentang Kami</h1>
      <p>
        Selamat datang di website kami! Kami menyediakan produk berkualitas
        dengan pelayanan yang terbaik.
      </p>

      <div class="tab">
        <div class="tab-daftar">
          <button type="button" class="tab-tombol">Visi Kami</button>
          <button type="button" class="tab-tombol">
            Mengapa Memilih Kami?
          </button>
        </div>

        <div class="tab-isi">
          <p>Menjadi pilihan terpercaya bagi pelanggan.</p>
        </div>

        <div class="tab-isi">
          <div class="keunggulan">
            <div class="kartu">
              <h3>Produk Berkualitas</h3>
              <p>Produk pilihan dengan kualitas terbaik.</p>
            </div>
            <div class="kartu">
              <h3>Harga Terjangkau</h3>
              <p>Pilihan produk sesuai kebutuhan.</p>
            </div>
            <div class="kartu">
              <h3>Pelayanan Ramah</h3>
              <p>Kami mengutamakan kepuasan pelanggan.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- akhir dari div class="keunggulan" ada di atas sini -->

      <section class="faq">
        <h2>Pertanyaan Umum</h2>

        <div class="faq-item">
          <button type="button" class="faq-tanya">
            Jam berapa Amba Cafe buka?
          </button>
          <div class="faq-jawab">
            Senin sampai Sabtu, pukul 10.00 sampai 22.00.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-tanya">
            Bagaimana cara memesan?
          </button>
          <div class="faq-jawab">
            Pilih menu di halaman Produk, lalu klik Pesan.
          </div>
        </div>

        <div class="faq-item">
          <button type="button" class="faq-tanya">
            Bagaimana cara menghubungi kami?
          </button>
          <div class="faq-jawab">
            Lewat telepon atau email di halaman Kontak.
          </div>
        </div>
      </section>

      <a class="tombol" href="katalog.php"> Lihat Katalog </a>
    </main>

    <!-- Footer -->
    <?php
    $footerCopyright = 'Amba Coffe Shop';
    require __DIR__ . '/includes/site-footer.php';
    ?>
    <?php
    $pageScripts = ['assets/js/main.js', 'custom-cursor/cursor-v3.js'];
    require __DIR__ . '/includes/footer.php';
    ?>
