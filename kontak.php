<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$values = ['nama' => '', 'email' => '', 'pesan' => ''];
$textLength = static function (string $value): int {
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    $length = preg_match_all('/./us', $value);
    return $length === false ? PHP_INT_MAX : $length;
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $errors[] = 'Sesi formulir tidak valid. Muat ulang halaman dan coba lagi.';
    }

    foreach ($values as $key => $default) {
        $postedValue = $_POST[$key] ?? $default;
        $values[$key] = is_string($postedValue) ? trim($postedValue) : $default;
    }

    if ($values['nama'] === '' || $textLength($values['nama']) < 3 || $textLength($values['nama']) > 100) {
        $errors[] = 'Nama wajib diisi dan harus terdiri dari 3 sampai 100 karakter.';
    }
    if ($values['email'] === '' || filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Alamat email wajib diisi dengan format yang valid.';
    }
    if ($values['pesan'] === '' || $textLength($values['pesan']) < 10 || $textLength($values['pesan']) > 1000) {
        $errors[] = 'Pesan wajib diisi dan harus terdiri dari 10 sampai 1000 karakter.';
    }

    if ($errors === []) {
        header('Location: kontak.php?sukses=1');
        exit;
    }
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit;
}

$success = ($_GET['sukses'] ?? null) === '1';
require_once __DIR__ . '/functions.php';
$pageTitle = 'Kontak - Amba Cafe Shop';
$pageStylesheets = ['kontak.css'];
$halaman_aktif = 'kontak';
$navClass = 'contact-nav';
$navigationItems = [
  ['page' => 'beranda', 'href' => 'index.php', 'label' => 'Beranda'],
  ['page' => 'katalog', 'href' => 'katalog.php', 'label' => 'Katalog'],
  ['page' => 'produk', 'href' => 'produk.php', 'label' => 'Produk'],
  ['page' => 'tentang', 'href' => 'tentang.php', 'label' => 'Tentang'],
];
require __DIR__ . '/includes/header.php';
?>
    <video class="bg-video bg-utama" autoplay muted loop playsinline></video>
    <div class="page-wrapper">
      <!-- NAVBAR -->
      <header class="contact-header">
        <?php require __DIR__ . '/includes/navigation.php'; ?>
      </header>

      <!-- KONTEN UTAMA -->
      <main class="contact-container">
        <section class="contact-heading">
          <span class="contact-badge">Kami Siap Membantu</span>
          <h1>Hubungi Kami</h1>
          <p>
            Punya pertanyaan, saran, atau ingin mengetahui lebih lanjut tentang
            Amba Cafe Shop? Jangan ragu untuk menghubungi kami!
          </p>
        </section>

        <section class="contact-content">
          <!-- INFORMASI KONTAK -->
          <div class="contact-info">
            <h2>Informasi Kontak</h2>
            <p>Temukan informasi untuk menghubungi kami.</p>

            <div class="info-item">
              <span>📍</span>
              <div>
                <h3>Alamat</h3>
                <p>Jln.Rusdiono Priyotanpobusono, ngawiland</p>
              </div>
            </div>

            <div class="info-item">
              <span>📞</span>
              <div>
                <h3>Telepon</h3>
                <p>0811 900 1234</p>
              </div>
            </div>

            <div class="info-item">
              <span>✉️</span>
              <div>
                <h3>Email</h3>
                <p>Ambacafeshop@gmail.com</p>
              </div>
            </div>

            <div class="info-item">
              <span>🕒</span>
              <div>
                <h3>Jam Operasional</h3>
                <p>Senin - sabtu</p>
                <p>10:00-22:00</p>
              </div>
            </div>
          </div>

          <!-- FORM PESAN -->
          <div class="contact-form">
            <h2>Kirim Pesan</h2>
            <p>Kami ingin mendengar pendapatmu!</p>

            <?php if ($success): ?>
              <p role="status">Pesan berhasil dikirim. Terima kasih telah menghubungi kami.</p>
            <?php endif; ?>
            <?php if ($errors !== []): ?>
              <div role="alert">
                <?php foreach ($errors as $error): ?>
                  <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <form id="contactForm" action="kontak.php" method="post">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
              <label for="nama">Nama Lengkap</label>
              <input
                type="text"
                id="nama"
                name="nama"
                value="<?= htmlspecialchars($values['nama'], ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Masukkan nama kamu"
                required
              />

              <label for="email">Alamat Email</label>
              <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($values['email'], ENT_QUOTES, 'UTF-8') ?>"
                placeholder="contoh@email.com"
                required
              />

              <label for="pesan">Pesan</label>
              <textarea
                id="pesan"
                name="pesan"
                rows="5"
                placeholder="Tuliskan pesan kamu..."
                required
              ><?= htmlspecialchars($values['pesan'], ENT_QUOTES, 'UTF-8') ?></textarea>

              <button type="submit" class="contact-button">Kirim Pesan</button>
            </form>
          </div>
        </section>

        <!-- CTA -->
        <section class="contact-cta">
          <h2>Terima Kasih Telah Mengunjungi Kami!</h2>
          <p>
            Nikmati berbagai pilihan makanan dan minuman dari Amba Cafe Shop.
          </p>
          <a href="katalog.php">Lihat Katalog</a>
        </section>
      </main>

      <!-- FOOTER -->
      <?php
      $footerClass = 'contact-footer';
      $footerLinks = [];
      $footerCopyright = '2026 Amba Cafe Shop. All Rights Reserved.';
      require __DIR__ . '/includes/site-footer.php';
      ?>
    </div>

    <script>
      const daftarVideo = [
        "femme soule 1.mp4",
        "femme soule 2.mp4",
        "femme soule 3.mp4",
      ];
      const video = document.querySelector(".bg-utama");

      function gantiVideo() {
        let giliran = Number(localStorage.getItem("giliranBg")) || 0;
        giliran = giliran % daftarVideo.length;

        video.src = daftarVideo[giliran];
        video.muted = true;
        video.play().catch(() => {});

        localStorage.setItem("giliranBg", giliran + 1);
      }

      // jalan saat halaman dibuka, termasuk lewat tombol Back
      window.addEventListener("pageshow", gantiVideo);
    </script>
    <?php
    $pageScripts = ['kontak.js', 'assets/js/main.js', 'custom-cursor/cursor-v3.js'];
    require __DIR__ . '/includes/footer.php';
    ?>
