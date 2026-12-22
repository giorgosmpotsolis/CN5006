<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Auth.php';

$auth = new Auth((new Database())->getConnection(), $translator);
if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = $auth->login($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($res['ok']) {
        header('Location: dashboard.php');
        exit;
    }
    $error = $res['message'];
}

$pageTitle  = $translator->get('login.title');
$activePage = 'login';

require __DIR__ . '/includes/header.php';
?>
  <main class="container auth-wrapper">
    <section class="card auth-card">
      <div class="auth-header">
        <span class="eyebrow"><?= e($translator->get('login.eyebrow')) ?></span>
        <h1><?= e($translator->get('login.heading')) ?></h1>
        <p><?= e($translator->get('login.subtitle')) ?></p>
      </div>

      <?php if ($error !== null): ?>
        <div class="alert alert-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form id="loginForm" method="post" action="login.php" novalidate>
        <div class="form-group">
          <label for="email"><?= e($translator->get('login.email')) ?></label>
          <input
            class="form-control"
            type="email"
            id="email"
            name="email"
            autocomplete="email"
            placeholder="<?= e($translator->get('login.email_ph')) ?>"
            required
            value="<?= e((string) ($_POST['email'] ?? '')) ?>"
          >
          <small class="field-error" data-error-for="email"></small>
        </div>

        <div class="form-group">
          <label for="password"><?= e($translator->get('login.password')) ?></label>
          <div class="input-with-action">
            <input
              class="form-control"
              type="password"
              id="password"
              name="password"
              autocomplete="current-password"
              placeholder="<?= e($translator->get('login.password_ph')) ?>"
              required
            >
            <button
              class="btn-inline-toggle"
              type="button"
              data-toggle-password="password"
              aria-label="<?= e($translator->get('js.toggle_pw_aria')) ?>"
            >
              <?= e($translator->get('js.show')) ?>
            </button>
          </div>
          <small class="field-error" data-error-for="password"></small>
        </div>

        <button class="btn btn-primary btn-block btn-lg" type="submit">
          <?= e($translator->get('login.submit')) ?>
        </button>
      </form>

      <p class="auth-switch">
        <?= e($translator->get('login.no_account')) ?>
        <a href="register.php"><?= e($translator->get('login.register_link')) ?></a>
      </p>
    </section>
  </main>
<?php
require __DIR__ . '/includes/footer.php';
