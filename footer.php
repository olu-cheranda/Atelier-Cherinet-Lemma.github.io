</main>

<footer class="site-footer">
  <div class="footer-grid">
    <div>
      <h3 class="footer-brand"><?= e(setting($pdo,'site_name')) ?></h3>
      <p class="muted"><?= e(setting($pdo,'subtitle')) ?></p>
      <p class="tagline-small"><?= e(setting($pdo,'tagline')) ?></p>
    </div>
    <div>
      <h4>Explore</h4>
      <a href="<?= url('projects.php') ?>">Projects</a>
      <a href="<?= url('services.php') ?>">Services</a>
      <a href="<?= url('about.php') ?>">About</a>
      <a href="<?= url('contact.php') ?>">Contact</a>
    </div>
    <div>
      <h4>Connect</h4>
      <?php
      $footerEmail = setting($pdo,'email');
      $footerContactLinks = setting_links($pdo, 'contact_links');
      $footerSocialLinks = setting_links($pdo, 'social_links');
      ?>
      <?php if ($footerEmail && $footerEmail !== 'your@email.com'): ?>
        <a href="mailto:<?= e($footerEmail) ?>"><?= e($footerEmail) ?></a>
      <?php endif; ?>
      <?php if (setting($pdo,'phone')): ?>
        <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', setting($pdo,'phone'))) ?>"><?= e(setting($pdo,'phone')) ?></a>
      <?php endif; ?>
      <?php if (setting($pdo,'location')): ?>
        <a href="https://www.google.com/maps/search/?api=1&query=<?= e(rawurlencode(setting($pdo,'location'))) ?>" target="_blank" rel="noopener"><?= e(setting($pdo,'location')) ?></a>
      <?php endif; ?>
      <?php foreach ($footerContactLinks as $link): ?>
        <a href="<?= e($link['url']) ?>"<?= preg_match('#^https?://#i', $link['url']) ? ' target="_blank" rel="noopener"' : '' ?>>
          <?= e($link['label']) ?>
        </a>
      <?php endforeach; ?>
      <div class="footer-social-links" aria-label="Social media">
        <?php if (setting($pdo,'instagram')): ?>
          <a href="<?= e(setting($pdo,'instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.4" cy="6.6" r=".8" class="social-fill"/></svg>
          </a>
        <?php endif; ?>
        <?php if (setting($pdo,'tiktok')): ?>
          <a href="<?= e(setting($pdo,'tiktok')) ?>" target="_blank" rel="noopener" aria-label="TikTok">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3v11.2a4.2 4.2 0 1 1-3.5-4.14V13.4a1.7 1.7 0 1 0 1 1.55V3h2.5c.4 2.2 1.8 3.8 4 4.2V10c-1.7-.1-3-.7-4-1.7V3z"/></svg>
          </a>
        <?php endif; ?>
        <?php if (setting($pdo,'telegram')): ?>
          <a href="https://t.me/<?= e(rawurlencode(setting($pdo,'telegram'))) ?>" target="_blank" rel="noopener" aria-label="Telegram">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21.7 3.3 18.6 20c-.2 1.2-1 1.5-2 .9l-5-3.7-2.4 2.3c-.3.3-.5.5-1 .5l.4-5.1 9.3-8.4c.4-.4-.1-.6-.6-.2L5.4 13.8.5 12.3c-1.1-.3-1.1-1.1.2-1.6L20.2 2.7c.9-.3 1.7.2 1.5.6z"/></svg>
          </a>
        <?php endif; ?>
        <?php if (setting($pdo,'linkedin')): ?>
          <a href="<?= e(setting($pdo,'linkedin')) ?>" target="_blank" rel="noopener" aria-label="LinkedIn">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5.2 8.5H2.5V21h2.7V8.5zM3.85 3A1.75 1.75 0 1 0 3.85 6.5 1.75 1.75 0 0 0 3.85 6.5 1.75 1.75 0 0 0 3.85 3zm17.65 10.7c0-3.75-2-5.5-4.67-5.5-2.15 0-3.11 1.18-3.65 2.02V8.5h-2.7V21h2.7v-6.18c0-1.63.31-3.2 2.33-3.2 1.99 0 2.02 1.86 2.02 3.31V21h2.7l.27-7.3z"/></svg>
          </a>
        <?php endif; ?>
        <?php foreach ($footerSocialLinks as $link): ?>
          <a href="<?= e($link['url']) ?>" target="_blank" rel="noopener"
             aria-label="<?= e($link['name']) ?>" title="<?= e($link['name']) ?>">
            <span class="social-text-icon"><?= e(mb_substr($link['name'], 0, 1)) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <p class="copyright">© <?= date('Y') ?> <?= e(setting($pdo,'site_name')) ?>. All rights reserved.</p>
</footer>

<script src="<?= asset('assets/js/main.js') ?>" defer></script>
<?php include __DIR__ . '/analytics.php'; ?>
</body>
</html>