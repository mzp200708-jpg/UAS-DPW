<?php foreach (($pageScripts ?? []) as $js): ?>
  <?php
  $scriptSrc = is_array($js) ? ($js['src'] ?? '') : $js;
  $scriptType = is_array($js) ? ($js['type'] ?? null) : null;
  if (!is_string($scriptSrc) || $scriptSrc === '') {
      continue;
  }
  ?>
  <script src="<?= htmlspecialchars($scriptSrc, ENT_QUOTES, 'UTF-8') ?>"<?= is_string($scriptType) && $scriptType !== '' ? ' type="' . htmlspecialchars($scriptType, ENT_QUOTES, 'UTF-8') . '"' : '' ?>></script>
<?php endforeach; ?>
</body>
</html>
