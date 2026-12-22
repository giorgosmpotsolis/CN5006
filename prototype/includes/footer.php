<?php
declare(strict_types=1);

/**
 * Shared site footer and JavaScript bundle loader partial.
 *
 * Expects:
 * - Translator $translator     Active localization helper
 * - bool       $includeLeaflet Whether to load the Leaflet JS library
 */

$translator     = $translator ?? new Translator();
$includeLeaflet = $includeLeaflet ?? false;
$jsTranslations = json_encode(
    $translator->getJsTranslations(),
    JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
);
?>
  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <strong class="footer-brand"><?= e($translator->get('app.name')) ?></strong>
        <p><?= e($translator->get('footer.desc')) ?></p>
      </div>
      <div class="footer-meta">
        <span><?= e($translator->get('footer.address')) ?></span>
        <span><?= e($translator->get('footer.contact')) ?></span>
        <span>&copy; <?= date('Y') ?> <?= e($translator->get('app.name')) ?>. <?= e($translator->get('footer.rights')) ?></span>
      </div>
    </div>
  </footer>

  <script>
    window.APP_I18N = <?= $jsTranslations !== false ? $jsTranslations : '{}' ?>;
  </script>
  <?php if ($includeLeaflet): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <?php endif; ?>
  <script src="js/app.js"></script>
</body>
</html>
