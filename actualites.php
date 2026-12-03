<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/news-layout.php';

$db = ri_db();
$pageSize = 3;
$total = (int) $db->query('SELECT COUNT(*) FROM posts')->fetchColumn();
$lastPage = max(1, (int) ceil($total / $pageSize));
$page = ri_page_number($lastPage);
$list = $db->prepare('SELECT id, slug, category, title, summary, zone, event_date, start_time, end_time, location, published_at FROM posts ORDER BY published_at DESC, id DESC LIMIT ? OFFSET ?');
$list->bindValue(1, $pageSize, PDO::PARAM_INT);
$list->bindValue(2, ($page - 1) * $pageSize, PDO::PARAM_INT);
$list->execute();
$posts = $list->fetchAll();

$pageUrl = static fn (int $number): string => 'actualites.php' . ($number === 1 ? '' : '?page=' . $number);
ri_head('Actualités', 'Retrouve les événements et les dernières nouvelles des zones Royal Impact.', canonicalPath: $pageUrl($page));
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

  <?php ri_pagination($page, $lastPage, $pageUrl, 'Pagination des actualités'); ?>
</section>
<?php ri_foot();
