<?php
declare(strict_types=1);

function ri_head(string $title, string $description, string $section = 'news', ?array $post = null, string $canonicalPath = 'actualites'): void
{
    header('X-Content-Type-Options: nosniff');
    $e = 'ri_escape';
    $canonical = $section === 'news' ? ri_url($post ? ri_article_path($post['slug']) : $canonicalPath) : '';
    ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $e($title) ?> | Royal Impact</title>
  <meta name="description" content="<?= $e($description) ?>">
  <link rel="icon" href="images/1blanc.png">
  <?php if ($section === 'news'): ?>
  <link rel="canonical" href="<?= $e($canonical) ?>">
  <meta property="og:type" content="<?= $post ? 'article' : 'website' ?>">
  <meta property="og:locale" content="fr_CI">
  <meta property="og:site_name" content="Royal Impact">
  <meta property="og:title" content="<?= $e($title) ?>">
  <meta property="og:description" content="<?= $e($description) ?>">
  <meta property="og:url" content="<?= $e($canonical) ?>">
  <?php if ($post): ?>
  <meta property="og:image" content="<?= $e(ri_url(ri_photo_path($post))) ?>">
  <meta property="og:image:alt" content="<?= $e($post['title']) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <?php endif ?>
  <?php endif ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/royal-impact.css?v=2">
  <link rel="stylesheet" href="css/actualites.css?v=6">
  <?php if ($section === 'zones' || $section === 'vision'): ?>
  <link rel="stylesheet" href="css/biographies.css?v=3">
  <?php endif ?>
  <link rel="stylesheet" href="css/navigation.css?v=2">
  <script src="js/navigation.js?v=3" defer></script>
  <script src="js/actualites.js" defer></script>
  <?php if ($section === 'vision'): ?>
  <script src="js/leader-carousel.js" defer></script>
  <?php endif ?>
</head>
<body class="news-page">
  <a class="skip-to-content" href="#contenu">Aller au contenu</a>
  <?php require __DIR__ . '/site-navigation.php'; ?>
  <main id="contenu">
    <?php
}

function ri_foot(): void
{
    ?>
  </main>
  <footer class="news-footer">
    <div class="container news-footer-inner">
      <a href="./" class="news-brand"><img src="images/1blanc.png" width="38" height="32" alt=""> Royal Impact</a>
      <nav class="news-nav" aria-label="Pied de page">
        <a href="actualites">Actualités</a>
        <a href="biblio">Bibliothèque</a>
        <a href="ADN">Arche de Noé</a>
        <?php require __DIR__ . '/admin-footer-link.php'; ?>
      </nav>
    </div>
  </footer>
</body>
</html>
    <?php
}

function ri_post_meta(array $post): void
{
    $e = 'ri_escape';
    ?>
    <p class="news-kicker">
      <span><?= $post['category'] === 'event' ? 'Événement' : 'Actualité' ?></span>
      <span><?= $e($post['zone']) ?></span>
    </p>
    <?php
}

function ri_event_facts(array $post): void
{
    if (!$post['event_date']) {
        return;
    }
    $e = 'ri_escape';
    ?>
    <dl class="news-facts">
      <div>
        <dt>Date</dt>
        <dd><time datetime="<?= $e($post['event_date']) ?>"><?= $e(ri_date($post['event_date'])) ?></time></dd>
      </div>
      <?php if ($post['start_time']): ?>
      <div><dt>Horaire</dt><dd><?= $e(ri_time_label($post)) ?></dd></div>
      <?php endif ?>
      <?php if ($post['location']): ?>
      <div><dt>Lieu</dt><dd><?= $e($post['location']) ?></dd></div>
      <?php endif ?>
    </dl>
    <?php
}

function ri_radah_transport_notice(): void
{
    if (!RI_RADAH_TRANSPORT_OPEN) {
        ?>
        <p class="news-alert"><strong>Les inscriptions au car sont fermées.</strong> Tu peux toujours t’inscrire à RADAH.</p>
        <?php
    }
}

function ri_post_card(array $post, bool $showZone = true, bool $preview = false): void
{
    $e = 'ri_escape';
    $href = ri_article_path($post['slug']);
    $event = $post['category'] === 'event';
    $title = $e($post['title']);
    ?>
    <article class="news-card">
      <a class="news-card-picture" href="<?= $e(ri_article_path($post['slug'])) ?>" tabindex="-1" aria-hidden="true">
        <img src="<?= $e(ri_photo_path($post)) ?>" alt="" loading="lazy">
      </a>
      <div class="news-card-content">
        <?php if ($showZone) { ri_post_meta($post); } ?>
        <?php if ($showZone): ?>
        <h2><a href="<?= $e($href) ?>"><?= $title ?></a></h2>
        <?php else: ?>
        <h3><a href="<?= $e($href) ?>"><?= $title ?></a></h3>
        <?php endif ?>
        <p class="news-summary"><?= $e($post['summary']) ?></p>
        <?php if ($preview && $event && $post['event_date']): ?>
        <?php ri_event_facts($post) ?>
        <?php else: ?>
        <p class="news-date">
          <time datetime="<?= $e($post['event_date'] ?: $post['published_at']) ?>"><?= $e(ri_date($post['event_date'] ?: $post['published_at'])) ?></time>
        </p>
        <?php endif ?>
        <?php if ($preview): ?>
        <?php if ($post['slug'] === RI_SEED_SLUG) { ri_radah_transport_notice(); } ?>
        <div class="news-article-actions">
          <a class="news-button news-button-secondary" href="<?= $e($href) ?>"><?= $event ? 'Voir l’événement' : 'Lire l’article' ?></a>
          <?php if ($post['slug'] === RI_SEED_SLUG): ?>
          <a class="news-button" href="<?= RI_INVITATION_PATH ?>">Confirmer ma présence</a>
          <?php endif ?>
        </div>
        <?php endif ?>
      </div>
    </article>
    <?php
}
