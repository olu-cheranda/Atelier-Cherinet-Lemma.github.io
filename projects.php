<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

$pageTitle = 'Projects';
$pageDesc  = 'Architecture, art and visual design projects by Atelier Cherinet Lema.';

$categories = $pdo->query("SELECT * FROM categories ORDER BY sort_order")->fetchAll();

$projects = $pdo->query("
    SELECT p.*, c.name AS category, c.slug AS category_slug
    FROM projects p JOIN categories c ON c.id = p.category_id
    ORDER BY p.is_featured DESC, p.id ASC
")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <p class="eyebrow">Portfolio</p>
  <h1>Projects</h1>
</section>

<section class="section container">

  <div class="filters" id="filters">
    <button class="filter-btn active" data-filter="all">All</button>
    <?php foreach ($categories as $c): ?>
      <button class="filter-btn" data-filter="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button>
    <?php endforeach; ?>
  </div>

  <div class="grid">
    <?php foreach ($projects as $p): ?>
      <a class="card" data-category="<?= e($p['category_slug']) ?>"
         href="<?= url('project-details.php?slug=' . urlencode($p['slug'])) ?>">
        <div class="card-img">
          <?php if ($p['cover_image']): ?>
            <img src="<?= e(url($p['cover_image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
          <?php else: ?>
            <div class="placeholder">No image yet</div>
          <?php endif; ?>
        </div>
        <div class="card-info">
          <span><?= e($p['category']) ?><?= $p['year'] ? ' · ' . e($p['year']) : '' ?></span>
          <h3><?= e($p['title']) ?></h3>
        </div>
      </a>
    <?php endforeach; ?>
  </div>

  <p class="muted center empty-msg" id="emptyMsg" hidden>No projects in this category yet.</p>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>