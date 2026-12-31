<?php
$pageTitle = $pageTitle ?? '';
$pageLanguage = $pageLanguage ?? 'id';
$pageStylesheets = $pageStylesheets ?? [];
$pageHeadScripts = $pageHeadScripts ?? [];
?>
<!doctype html>
<html lang="<?= htmlspecialchars($pageLanguage, ENT_QUOTES, 'UTF-8') ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="icon" href="data:,">
  <?php foreach (($pageStylesheets ?? []) as $css): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($css, ENT_QUOTES, 'UTF-8') ?>">
  <?php endforeach; ?>
  <?php foreach ($pageHeadScripts as $script): ?>
    <script src="<?= htmlspecialchars($script['src'], ENT_QUOTES, 'UTF-8') ?>"<?= isset($script['type']) ? ' type="' . htmlspecialchars($script['type'], ENT_QUOTES, 'UTF-8') . '"' : '' ?>></script>
  <?php endforeach; ?>
</head>
<body>
