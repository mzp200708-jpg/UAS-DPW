<?php
require_once __DIR__ . '/includes/proteksi.php';
requireAdminSession();
require_once __DIR__ . '/../functions.php';
require_once __DIR__ . '/../includes/koneksi.php';

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$successMessages = [
    'tambah' => 'Produk berhasil ditambahkan.',
    'edit' => 'Produk berhasil diperbarui.',
    'hapus' => 'Produk berhasil dihapus.',
    'gagal-hapus' => 'Produk tidak ditemukan atau gagal dihapus.',
];
$successKey = $_GET['sukses'] ?? null;
$successMessage = is_string($successKey) && isset($successMessages[$successKey])
    ? $successMessages[$successKey]
    : null;

require_once __DIR__ . '/../data-produk.php';
$pageTitle = 'Produk Admin - Amba Cafe';
$pageStylesheets = ['produk.css'];
require __DIR__ . '/../includes/header.php';
?>
    <aside class="sidebar">
        <h2>Amba Cafe</h2>
        <p><?= htmlspecialchars($_SESSION['admin_nama'], ENT_QUOTES, 'UTF-8') ?></p>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="produk.php" class="aktif">Produk</a>
            <a href="tambah-produk.php">Tambah Produk</a>
            <a href="edit-produk.php?id=1">Edit Produk</a>
            <a href="logout.php">Keluar</a>
        </nav>
    </aside>

    <main id="konten-utama">
        <article>
            <h2>Semua Menu</h2>
        </article>
        <?php if ($successMessage !== null): ?>
            <p role="status"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </main>

    <section class="tabel-produk">
        <table>
            <caption>Daftar Produk</caption>
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Produk</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produk as $index => $item): ?>
                    <?php $statusClass = $item['status'] === 'Habis' ? 'habis' : 'tersedia'; ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars(formatRupiah($item['harga']), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge <?= $statusClass ?>"><?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td>
                            <div class="aksi">
                                <a class="btn-lihat" href="../detail-produk.php?id=<?= (int) $item['id'] ?>">Lihat</a>
                                <a class="btn-edit" href="edit-produk.php?id=<?= (int) $item['id'] ?>">Edit</a>
                                <form method="post" action="hapus-produk.php" onsubmit="return confirm('Hapus produk ini?')">
                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn-hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <div class="menu">
        <?php foreach ($produk as $item): ?>
            <?php $statusClass = $item['status'] === 'Habis' ? 'habis' : 'tersedia'; ?>
            <article class="item">
                <a href="../detail-produk.php?id=<?= (int) $item['id'] ?>">
                    <img src="<?= htmlspecialchars($item['gambar'] ?? '', ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?>">
                </a>
                <div class="item-info">
                    <h3><?= htmlspecialchars($item['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="tagline"><?= htmlspecialchars($item['tagline'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                    <p><?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="harga"><?= htmlspecialchars(formatRupiah($item['harga']), ENT_QUOTES, 'UTF-8') ?></p>
                    <span class="badge <?= $statusClass ?>"><?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?></span>
                    <div class="aksi">
                        <a class="btn-lihat" href="../detail-produk.php?id=<?= (int) $item['id'] ?>">Lihat</a>
                        <a class="btn-edit" href="edit-produk.php?id=<?= (int) $item['id'] ?>">Edit</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

<?php
$pageScripts = ['../assets/js/main.js', '../custom-cursor/cursor-v3.js'];
require __DIR__ . '/../includes/footer.php';
?>
