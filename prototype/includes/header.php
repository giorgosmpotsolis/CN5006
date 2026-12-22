<?php
declare(strict_types=1);

/**
 * Shared HTML head and top navigation bar partial with bilingual switcher.
 *
 * Expects:
 * - Translator $translator     Active localization helper
 * - Auth       $auth           Authenticated session helper
 * - string     $pageTitle      Document <title> text
 * - string     $activePage     Active nav identifier ('home'|'login'|'register'|'dashboard')
 * - bool       $includeLeaflet Whether to include Leaflet CSS in <head>
 */

if (!function_exists('e')) {
    /**
     * Escapes a string safely for HTML output.
     *
     * @param string $value Raw string
     * @return string Escaped HTML string
     */
    function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

$translator     = $translator ?? new Translator();
$langCode       = $translator->getLang();
$pageTitle      = $pageTitle ?? $translator->get('app.name');
$activePage     = $activePage ?? '';
$includeLeaflet = $includeLeaflet ?? false;
$isLoggedIn     = isset($auth) && $auth instanceof Auth && $auth->isLoggedIn();
?>
<!DOCTYPE html>
<html lang="<?= e($langCode) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="pictures/library-logo.svg">
  <link rel="stylesheet" href="css/style.css?v=<?= (int) @filemtime(__DIR__ . '/../css/style.css') ?>">
  <?php if ($includeLeaflet): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <?php endif; ?>
</head>
<body>
  <header class="site-header">
    <div class="container nav-bar">
      <a class="brand" href="index.php">
        <img
          class="brand-logo"
          src="pictures/library-logo.svg?v=<?= (int) @filemtime(__DIR__ . '/../pictures/library-logo.svg') ?>"
          alt="<?= e($translator->get('app.name')) ?>"
          width="44"
          height="44"
        >
        <span class="brand-text">
          <strong><?= e($translator->get('app.name')) ?></strong>
          <small><?= e($translator->get('app.tagline')) ?></small>
        </span>
      </a>

      <button
        class="nav-toggle"
        type="button"
        aria-expanded="false"
        aria-controls="mainNav"
        aria-label="<?= e($translator->get('nav.toggle_aria')) ?>"
      >
        <span></span>
        <span></span>
        <span></span>
      </button>

      <nav id="mainNav" class="nav-links" aria-label="<?= e($translator->get('nav.aria_label')) ?>">
        <a class="nav-link <?= $activePage === 'home' ? 'is-active' : '' ?>" href="index.php">
          <?= e($translator->get('nav.home')) ?>
        </a>

        <div class="lang-switch" role="group" aria-label="<?= e($translator->get('nav.lang_aria')) ?>">
          <a
            href="<?= e($translator->buildSwitchUrl('el')) ?>"
            class="lang-btn <?= $langCode === 'el' ? 'is-active' : '' ?>"
            hreflang="el"
          >EL</a>
          <a
            href="<?= e($translator->buildSwitchUrl('en')) ?>"
            class="lang-btn <?= $langCode === 'en' ? 'is-active' : '' ?>"
            hreflang="en"
          >EN</a>
        </div>

        <?php if ($isLoggedIn): ?>
          <span class="user-pill">
            <?= e((string) $_SESSION['username']) ?>
            <em><?= e(Auth::getRoleLabel((int) $_SESSION['role_id'], $translator)) ?></em>
          </span>
          <a class="btn btn-primary <?= $activePage === 'dashboard' ? 'is-active' : '' ?>" href="dashboard.php">
            <?= e($translator->get('nav.dashboard')) ?>
          </a>
          <a class="btn btn-outline" href="logout.php"><?= e($translator->get('nav.logout')) ?></a>
        <?php else: ?>
          <a class="btn btn-outline <?= $activePage === 'login' ? 'is-active' : '' ?>" href="login.php">
            <?= e($translator->get('nav.login')) ?>
          </a>
          <a class="btn btn-primary <?= $activePage === 'register' ? 'is-active' : '' ?>" href="register.php">
            <?= e($translator->get('nav.register')) ?>
          </a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
