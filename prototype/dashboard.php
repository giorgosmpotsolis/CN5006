<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/classes/DashboardView.php';

$auth = new Auth((new Database())->getConnection(), $translator);
$auth->requireLogin();

$roleId   = (int) $_SESSION['role_id'];
$username = (string) $_SESSION['username'];
$view     = (string) ($_GET['view'] ?? 'home');

$menuItems = DashboardView::getMenuForRole($roleId, $translator);
$resolved  = DashboardView::resolveView($view, $auth, $translator);

if ($resolved['status'] === 'forbidden') {
    http_response_code(403);
} elseif ($resolved['status'] === 'not_found') {
    http_response_code(404);
}

$pageTitle  = $translator->get('dash.title');
$activePage = 'dashboard';

require __DIR__ . '/includes/header.php';
?>
  <main class="container dash-layout">
    <aside class="card dash-sidebar" aria-label="<?= e($translator->get('dash.sidebar_aria')) ?>">
      <div class="dash-profile">
        <span class="role-badge <?= $roleId === ROLE_LIBRARIAN ? 'role-librarian' : 'role-member' ?>">
          <?= e(Auth::getRoleLabel($roleId, $translator)) ?>
        </span>
        <strong><?= e($username) ?></strong>
        <small><?= e($translator->get('dash.user_id')) ?> #<?= (int) $_SESSION['user_id'] ?></small>
      </div>

      <h2 class="sidebar-title"><?= e($translator->get('dash.nav_heading')) ?></h2>
      <ul class="menu-list">
        <?php foreach ($menuItems as $key => $item): ?>
          <li>
            <a
              href="dashboard.php?view=<?= e($key) ?>"
              class="<?= ($resolved['status'] === 'ok' && $resolved['view'] === $key) ? 'active' : '' ?>"
            >
              <?= e($item['label']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </aside>

    <section class="card dash-main">
      <?php if ($resolved['status'] === 'forbidden'): ?>
        <div class="alert alert-error" role="alert">
          <strong>Forbidden Action</strong>
        </div>
        <h1><?= e($translator->get('dash.forbidden_title')) ?></h1>
        <p><?= e($translator->get('dash.forbidden_desc', ['role' => Auth::getRoleLabel($roleId, $translator)])) ?></p>
        <a class="btn btn-primary" href="dashboard.php?view=home"><?= e($translator->get('dash.back_home')) ?></a>

      <?php elseif ($resolved['status'] === 'not_found'): ?>
        <div class="alert alert-error" role="alert"><?= e($translator->get('dash.not_found')) ?></div>
        <a class="btn btn-primary" href="dashboard.php?view=home"><?= e($translator->get('dash.back_home')) ?></a>

      <?php elseif ($resolved['view'] === 'home'): ?>
        <span class="eyebrow"><?= e($resolved['meta']['badge']) ?></span>
        <h1><?= e($translator->get('dash.welcome', ['username' => $username])) ?></h1>
        <p class="lead-sm"><?= e($resolved['meta']['description']) ?></p>

        <div class="dash-summary-grid">
          <div class="stat-tile">
            <span><?= e($translator->get('dash.stat_role')) ?></span>
            <strong><?= e(Auth::getRoleLabel($roleId, $translator)) ?></strong>
          </div>
          <div class="stat-tile">
            <span><?= e($translator->get('dash.stat_session')) ?></span>
            <strong><?= e($translator->get('dash.stat_session_val')) ?></strong>
          </div>
          <div class="stat-tile">
            <span><?= e($translator->get('dash.stat_modules')) ?></span>
            <strong><?= e($translator->get('dash.stat_modules_val', ['count' => (string) (count($menuItems) - 1)])) ?></strong>
          </div>
        </div>

        <h2 class="section-subtitle"><?= e($translator->get('dash.role_options')) ?></h2>
        <div class="placeholder-grid">
          <?php foreach ($menuItems as $key => $item): ?>
            <?php if ($key === 'home') { continue; } ?>
            <a class="placeholder-card" href="dashboard.php?view=<?= e($key) ?>">
              <h3><?= e($item['label']) ?></h3>
              <p><?= e($item['description']) ?></p>
            </a>
          <?php endforeach; ?>
        </div>

      <?php else: ?>
        <span class="eyebrow"><?= e($resolved['meta']['badge']) ?></span>
        <h1><?= e($resolved['meta']['label']) ?></h1>
        <p class="lead-sm"><?= e($resolved['meta']['description']) ?></p>

        <div class="placeholder-banner">
          <strong><?= e($translator->get('dash.ph_title')) ?></strong>
          <p><?= e($translator->get('dash.ph_desc')) ?></p>
        </div>
      <?php endif; ?>
    </section>
  </main>
<?php
require __DIR__ . '/includes/footer.php';
