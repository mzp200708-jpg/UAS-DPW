<?php
$halaman_aktif = $halaman_aktif ?? '';
$navClass = $navClass ?? '';
?>
<nav<?= $navClass !== '' ? ' class="' . htmlspecialchars($navClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
  <?php foreach ($navigationItems as $item): ?>
    <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"<?= $item['page'] === $halaman_aktif ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></a>
  <?php endforeach; ?>
</nav>
