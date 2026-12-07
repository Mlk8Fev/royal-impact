<?php
declare(strict_types=1);

function ri_admin_path(string $view): string
{
    return $view === 'accueil' ? 'espace-zones.php' : 'espace-zones.php?vue=' . rawurlencode($view);
}

function ri_admin_views(bool $hasZone, bool $isAdmin): array
{
    $views = [
        'accueil' => ['Vue d’ensemble', 'bi-grid-1x2'],
        'nouvelle' => ['Nouvelle publication', 'bi-pencil-square'],
        'publications' => ['Mes publications', 'bi-journal-text'],
    ];
    if ($hasZone) {
        $views['zone'] = ['Fiche de zone', 'bi-geo-alt'];
    }
    if ($isAdmin) {
        $views['responsables'] = ['Responsables', 'bi-people'];
        $views['invitations'] = ['Inscriptions RADAH', 'bi-calendar-check'];
    }
    return $views;
}

function ri_admin_head(string $title): void
{
    header('X-Content-Type-Options: nosniff');
    ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= ri_escape($title) ?> | Espace zones · Royal Impact</title>
  <link rel="icon" href="images/1blanc.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/bootstrap-icons.css">
  <link rel="stylesheet" href="css/royal-impact.css?v=2">
  <link rel="stylesheet" href="css/actualites.css?v=2">
  <link rel="stylesheet" href="css/administration.css?v=3">
  <script src="js/actualites.js" defer></script>
  <script src="js/administration.js" defer></script>
</head>
<body class="news-page admin-page">
  <a class="skip-to-content" href="#contenu">Aller au contenu</a>
    <?php
}

function ri_admin_alerts(string $error, string $notice): void
{
    if ($error !== '') {
        ?><p class="news-alert news-alert-error" role="alert"><?= ri_escape($error) ?></p><?php
    }
    if ($notice !== '') {
        ?><p class="news-alert" role="status"><?= ri_escape($notice) ?></p><?php
    }
}

function ri_admin_posts(array $posts): void
{
    if (!$posts) {
        ?>
        <div class="admin-empty">
          <i class="bi bi-journal-text" aria-hidden="true"></i>
          <p>Tes articles apparaîtront ici dès ta première publication.</p>
        </div>
        <?php
        return;
    }
    $e = 'ri_escape';
    ?>
    <ul class="admin-post-list">
      <?php foreach ($posts as $post): ?>
      <li>
        <a href="<?= $e(ri_article_path($post['slug'])) ?>">
          <i class="bi bi-journal-text" aria-hidden="true"></i>
          <span><strong><?= $e($post['title']) ?></strong><time datetime="<?= $e($post['published_at']) ?>"><?= $e(ri_date($post['published_at'])) ?></time></span>
          <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
        </a>
      </li>
      <?php endforeach ?>
    </ul>
    <?php
}
