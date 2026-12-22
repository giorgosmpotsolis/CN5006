<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Auth.php';

$auth = new Auth((new Database())->getConnection(), $translator);

$pageTitle      = $translator->get('home.title');
$activePage     = 'home';
$includeLeaflet = true;

require __DIR__ . '/includes/header.php';
?>
  <main>
    <section class="hero">
      <div class="container hero-grid">
        <div class="hero-content">
          <span class="eyebrow"><?= e($translator->get('home.eyebrow')) ?></span>
          <h1><?= e($translator->get('home.hero_title')) ?></h1>
          <p class="lead"><?= e($translator->get('home.hero_lead')) ?></p>
          <div class="hero-actions">
            <?php if ($auth->isLoggedIn()): ?>
              <a class="btn btn-primary btn-lg" href="dashboard.php"><?= e($translator->get('home.cta_dashboard')) ?></a>
              <a class="btn btn-ghost btn-lg" href="#location"><?= e($translator->get('home.cta_location')) ?></a>
            <?php else: ?>
              <a class="btn btn-primary btn-lg" href="register.php"><?= e($translator->get('home.cta_register')) ?></a>
              <a class="btn btn-ghost btn-lg" href="login.php"><?= e($translator->get('home.cta_login')) ?></a>
            <?php endif; ?>
          </div>

          <dl class="hero-stats">
            <div>
              <dt><?= e($translator->get('home.stat1_val')) ?></dt>
              <dd><?= e($translator->get('home.stat1_lbl')) ?></dd>
            </div>
            <div>
              <dt><?= e($translator->get('home.stat2_val')) ?></dt>
              <dd><?= e($translator->get('home.stat2_lbl')) ?></dd>
            </div>
            <div>
              <dt><?= e($translator->get('home.stat3_val')) ?></dt>
              <dd><?= e($translator->get('home.stat3_lbl')) ?></dd>
            </div>
          </dl>
        </div>

        <div class="hero-media card">
          <img
            src="pictures/library-hero.jpg?v=<?= (int) @filemtime(__DIR__ . '/pictures/library-hero.jpg') ?>"
            alt="<?= e($translator->get('home.hero_img_alt')) ?>"
          >
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-heading">
          <span class="eyebrow"><?= e($translator->get('home.spaces_eyebrow')) ?></span>
          <h2><?= e($translator->get('home.spaces_title')) ?></h2>
        </div>

        <div class="gallery-grid">
          <article class="card media-card">
            <img
              src="pictures/reading-room.jpg?v=<?= (int) @filemtime(__DIR__ . '/pictures/reading-room.jpg') ?>"
              alt="<?= e($translator->get('home.room_img_alt')) ?>"
              loading="lazy"
            >
            <div class="media-card-body">
              <h3><?= e($translator->get('home.room_title')) ?></h3>
              <p><?= e($translator->get('home.room_desc')) ?></p>
            </div>
          </article>

          <article class="card media-card">
            <img
              src="pictures/digital-catalog.jpg?v=<?= (int) @filemtime(__DIR__ . '/pictures/digital-catalog.jpg') ?>"
              alt="<?= e($translator->get('home.catalog_img_alt')) ?>"
              loading="lazy"
            >
            <div class="media-card-body">
              <h3><?= e($translator->get('home.catalog_title')) ?></h3>
              <p><?= e($translator->get('home.catalog_desc')) ?></p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="section section-tinted">
      <div class="container info-grid">
        <article class="card info-card">
          <span class="info-tag"><?= e($translator->get('home.info1_tag')) ?></span>
          <h3><?= e($translator->get('home.info1_title')) ?></h3>
          <p>
            <strong><?= e($translator->get('home.info1_mon_fri')) ?></strong> <?= e($translator->get('home.info1_mon_fri_h')) ?><br>
            <strong><?= e($translator->get('home.info1_sat')) ?></strong> <?= e($translator->get('home.info1_sat_h')) ?><br>
            <strong><?= e($translator->get('home.info1_sun')) ?></strong> <?= e($translator->get('home.info1_sun_h')) ?>
          </p>
        </article>

        <article class="card info-card">
          <span class="info-tag"><?= e($translator->get('home.info2_tag')) ?></span>
          <h3><?= e($translator->get('home.info2_title')) ?></h3>
          <p>
            <strong><?= e($translator->get('home.info2_mem_lbl')) ?></strong> <?= e($translator->get('home.info2_mem_desc')) ?><br>
            <strong><?= e($translator->get('home.info2_lib_lbl')) ?></strong> <?= e($translator->get('home.info2_lib_desc')) ?>
          </p>
        </article>

        <article class="card info-card">
          <span class="info-tag"><?= e($translator->get('home.info3_tag')) ?></span>
          <h3><?= e($translator->get('home.info3_title')) ?></h3>
          <p>
            <strong><?= e($translator->get('home.info3_addr_lbl')) ?></strong> <?= e($translator->get('home.info3_addr_val')) ?><br>
            <strong><?= e($translator->get('home.info3_email_lbl')) ?></strong> info@athenslibrary.gr<br>
            <strong><?= e($translator->get('home.info3_phone_lbl')) ?></strong> 210 364 0140
          </p>
        </article>
      </div>
    </section>

    <section id="location" class="section">
      <div class="container">
        <div class="card map-section-card">
          <div class="map-layout">
            <div class="map-details">
              <span class="eyebrow"><?= e($translator->get('home.map_eyebrow')) ?></span>
              <h2><?= e($translator->get('home.map_title')) ?></h2>
              <p><?= e($translator->get('home.map_desc')) ?></p>
              <ul class="detail-list">
                <li><strong><?= e($translator->get('home.map_addr_lbl')) ?></strong> <?= e($translator->get('home.map_addr_val')) ?></li>
                <li><strong><?= e($translator->get('home.map_coords_lbl')) ?></strong> 37.9818° N, 23.7324° E</li>
                <li><strong><?= e($translator->get('home.map_park_lbl')) ?></strong> <?= e($translator->get('home.map_park_val')) ?></li>
              </ul>
            </div>

            <div
              id="library-map"
              data-lat="37.9818"
              data-lng="23.7324"
              data-title="<?= e($translator->get('app.name')) ?>"
              data-address="<?= e($translator->get('home.map_addr_val')) ?>"
              aria-label="<?= e($translator->get('home.map_aria')) ?>"
            ></div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php
require __DIR__ . '/includes/footer.php';
