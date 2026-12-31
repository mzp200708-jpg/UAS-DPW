<?php
$footerClass = $footerClass ?? '';
$footerElementId = $footerElementId ?? '';
$footerCopyright = $footerCopyright ?? 'Amba Cafe Shop';
$footerLinks = $footerLinks ?? [
    ['href' => 'mailto:Ambacafeshop@gmail.com', 'label' => 'Ambacafeshop@gmail.com'],
    ['href' => 'tel:+62811900123', 'label' => '0811 900 1234'],
];
?>
<footer<?= $footerElementId !== '' ? ' id="' . htmlspecialchars($footerElementId, ENT_QUOTES, 'UTF-8') . '"' : '' ?><?= $footerClass !== '' ? ' class="' . htmlspecialchars($footerClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
  <?php if ($footerLinks !== []): ?>
    <p>
      <?php foreach ($footerLinks as $link): ?>
        <a href="<?= htmlspecialchars($link['href'], ENT_QUOTES, 'UTF-8') ?>"<?= isset($link['target']) ? ' target="' . htmlspecialchars($link['target'], ENT_QUOTES, 'UTF-8') . '"' : '' ?><?= isset($link['rel']) ? ' rel="' . htmlspecialchars($link['rel'], ENT_QUOTES, 'UTF-8') . '"' : '' ?>><?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?></a>
      <?php endforeach; ?>
    </p>
  <?php endif; ?>
  <p>&copy; <?= htmlspecialchars($footerCopyright, ENT_QUOTES, 'UTF-8') ?></p>
</footer>
