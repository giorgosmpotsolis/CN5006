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

$feedback    = null;
$fieldErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $feedback    = $auth->register(
        $_POST['username'] ?? '',
        $_POST['email'] ?? '',
        $_POST['password'] ?? '',
        $_POST['role'] ?? '',
        $_POST['reg_code'] ?? ''
    );
    $fieldErrors = $feedback['errors'] ?? [];
}

$pageTitle  = $translator->get('reg.title');
$activePage = 'register';

require __DIR__ . '/includes/header.php';
?>
  <main class="container auth-wrapper">
    <section class="card auth-card">
      <div class="auth-header">
        <span class="eyebrow"><?= e($translator->get('reg.eyebrow')) ?></span>
        <h1><?= e($translator->get('reg.heading')) ?></h1>
        <p><?= e($translator->get('reg.subtitle')) ?></p>
      </div>

      <?php if ($feedback !== null): ?>
        <div class="alert <?= $feedback['ok'] ? 'alert-success' : 'alert-error' ?>" role="alert">
          <?= e($feedback['message']) ?>
        </div>
      <?php endif; ?>

      <form id="registerForm" method="post" action="register.php" novalidate>
        <div class="form-group">
          <label for="username"><?= e($translator->get('reg.username')) ?></label>
          <input
            class="form-control <?= isset($fieldErrors['username']) ? 'is-invalid' : '' ?>"
            type="text"
            id="username"
            name="username"
            minlength="3"
            maxlength="50"
            autocomplete="username"
            placeholder="<?= e($translator->get('reg.username_ph')) ?>"
            required
            value="<?= e((string) ($_POST['username'] ?? '')) ?>"
          >
          <small class="field-error" data-error-for="username">
            <?= e($fieldErrors['username'] ?? '') ?>
          </small>
        </div>

        <div class="form-group">
          <label for="email"><?= e($translator->get('reg.email')) ?></label>
          <input
            class="form-control <?= isset($fieldErrors['email']) ? 'is-invalid' : '' ?>"
            type="email"
            id="email"
            name="email"
            autocomplete="email"
            placeholder="<?= e($translator->get('reg.email_ph')) ?>"
            required
            value="<?= e((string) ($_POST['email'] ?? '')) ?>"
          >
          <small class="field-error" data-error-for="email">
            <?= e($fieldErrors['email'] ?? '') ?>
          </small>
        </div>

        <div class="form-group">
          <label for="password"><?= e($translator->get('reg.password')) ?></label>
          <div class="input-with-action">
            <input
              class="form-control <?= isset($fieldErrors['password']) ? 'is-invalid' : '' ?>"
              type="password"
              id="password"
              name="password"
              minlength="6"
              autocomplete="new-password"
              placeholder="<?= e($translator->get('reg.password_ph')) ?>"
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
          <small class="field-error" data-error-for="password">
            <?= e($fieldErrors['password'] ?? '') ?>
          </small>
        </div>

        <div class="form-group">
          <label for="role"><?= e($translator->get('reg.role')) ?></label>
          <select
            class="form-control <?= isset($fieldErrors['role']) ? 'is-invalid' : '' ?>"
            id="role"
            name="role"
            required
          >
            <option value=""><?= e($translator->get('reg.role_placeholder')) ?></option>
            <option value="member" <?= (($_POST['role'] ?? '') === 'member') ? 'selected' : '' ?>>
              <?= e($translator->get('role.member')) ?>
            </option>
            <option value="librarian" <?= (($_POST['role'] ?? '') === 'librarian') ? 'selected' : '' ?>>
              <?= e($translator->get('role.librarian')) ?>
            </option>
          </select>
          <small class="field-error" data-error-for="role">
            <?= e($fieldErrors['role'] ?? '') ?>
          </small>
        </div>

        <div class="form-group">
          <label for="reg_code"><?= e($translator->get('reg.code')) ?></label>
          <input
            class="form-control <?= isset($fieldErrors['reg_code']) ? 'is-invalid' : '' ?>"
            type="text"
            id="reg_code"
            name="reg_code"
            autocomplete="off"
            placeholder="<?= e($translator->get('reg.code_ph')) ?>"
            required
          >
          <small class="field-error" data-error-for="reg_code">
            <?= e($fieldErrors['reg_code'] ?? '') ?>
          </small>
        </div>

        <button class="btn btn-primary btn-block btn-lg" type="submit">
          <?= e($translator->get('reg.submit')) ?>
        </button>
      </form>

      <p class="auth-switch">
        <?= e($translator->get('reg.have_account')) ?>
        <a href="login.php"><?= e($translator->get('reg.login_link')) ?></a>
      </p>
    </section>
  </main>
<?php
require __DIR__ . '/includes/footer.php';
