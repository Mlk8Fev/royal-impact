<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/news-layout.php';

$db = ri_db();
$pageSize = 6;
$total = (int) $db->query('SELECT COUNT(*) FROM posts')->fetchColumn();
$lastPage = max(1, (int) ceil($total / $pageSize));
$page = max(1, min($lastPage, filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1));
$list = $db->prepare('SELECT id, slug, category, title, summary, zone, event_date, start_time, end_time, location, published_at FROM posts ORDER BY published_at DESC, id DESC LIMIT ? OFFSET ?');
$list->bindValue(1, $pageSize, PDO::PARAM_INT);
$list->bindValue(2, ($page - 1) * $pageSize, PDO::PARAM_INT);
$list->execute();
$posts = $list->fetchAll();

ri_head('Actualités', 'Retrouve les événements et les dernières nouvelles des zones Royal Impact.');
?>
<section class="container news-list">
  <header class="news-intro">
    <h1>Actualités</h1>
    <p>Les événements et les dernières nouvelles de Royal Impact.</p>
  </header>

  <div class="news-feed">
    <?php foreach ($posts as $post) { ri_post_card($post, true, true); } ?>
  </div>

  <?php if (!$posts): ?><p class="news-summary">Aucune publication pour le moment.</p><?php endif ?>

  <?php if ($lastPage > 1): ?>
  <nav class="news-pages" aria-label="Pagination des actualités">
    <?php if ($page > 1): ?><a href="?page=<?= $page - 1 ?>">Précédente</a><?php endif ?>
    <span>Page <?= $page ?> sur <?= $lastPage ?></span>
    <?php if ($page < $lastPage): ?><a href="?page=<?= $page + 1 ?>">Suivante</a><?php endif ?>
  </nav>
  <?php endif ?>
</section>
<?php ri_foot();
