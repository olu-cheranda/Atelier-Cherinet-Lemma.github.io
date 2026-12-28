<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/functions.php';

$pageTitle = 'Services';
$pageDesc  = 'Architecture, 3D visualization, art and visual design services.';

$rows = $pdo->query("SELECT * FROM services ORDER BY sort_order, id")->fetchAll();
$groups = [];
foreach ($rows as $r) { $groups[$r['group_name']][] = $r; }

include __DIR__ . '/includes/header.php';
?>

<section class="page-head">
  <p class="eyebrow">What we do</p>
  <h1>Services</h1>
</section>

<section class="section container">
  <?php foreach ($groups as $groupName => $items): ?>
    <div class="service-group reveal">
      <h2><?= e($groupName) ?></h2>
      <div class="service-list">
        <?php foreach ($items as $s): ?>
          <article class="service-item">
            <h3><?= e($s['title']) ?></h3>
            <p><?= e($s['description']) ?></p>
            <a class="link-arrow"
               href="<?= url('contact.php?type=' . urlencode($groupName) . '&subject=' . urlencode($s['title'])) ?>">
              Inquire →
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>