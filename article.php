<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/news-layout.php';

$db = ri_db();
$slug = $_GET['slug'] ?? '';
$post = is_string($slug) && preg_match('/\A[a-z0-9-]{1,100}\z/', $slug) ? ri_find_post($db, $slug) : null;
if (!$post) {
    http_response_code(404);
    ri_head('Article introuvable', 'Cette publication n’existe pas.');
    ?>
    <section class="container news-intro">
      <h1>Article introuvable</h1>
      <a class="news-button" href="actualites">Voir les actualités</a>
    </section>
    <?php ri_foot();
    exit;
}

$positions = $db->prepare('SELECT position FROM photos WHERE post_id = ? AND position > 1 ORDER BY position');
$positions->execute([$post['id']]);
$extraPhotos = $positions->fetchAll(PDO::FETCH_COLUMN);
$shareUrl = ri_url(ri_article_path($post['slug']));
$zone = $post['zone_slug'] ? ri_zone_find($db, $post['zone_slug']) : null;
$coverAlt = match ($post['slug']) {
    RI_SEED_SLUG => 'Affiche officielle de RADAH, quatrième édition, Lumière des nations',
    RI_COLLECTION_SLUG => 'Affiche officielle de La Grande Collecte de l’Arche de Noé et Royal Impact',
    default => $post['title'],
};
$e = 'ri_escape';

ri_head($post['title'], $post['summary'], 'news', $post);
?>
<article class="container news-article">
  <a class="news-back" href="actualites">Toutes les actualités</a>
  <div class="news-article-grid">
    <figure class="news-article-picture">
      <img src="<?= $e(ri_photo_path($post)) ?>" alt="<?= $e($coverAlt) ?>" fetchpriority="high">
    </figure>
    <div class="news-article-content">
      <?php ri_post_meta($post) ?>
      <h1><?= $e($post['title']) ?></h1>
      <p class="news-summary"><?= $e($post['summary']) ?></p>
      <?php ri_event_facts($post) ?>
      <div class="news-body">
        <?php foreach (preg_split('/\R(?:\h*\R)+/u', $post['body']) as $paragraph): ?>
        <p><?= nl2br($e($paragraph), false) ?></p>
        <?php endforeach ?>
      </div>
      <?php if ($post['slug'] === RI_SEED_SLUG): ?>
      <?php ri_radah_transport_notice(); ?>
      <div class="news-article-actions">
        <a class="news-button" href="<?= RI_INVITATION_PATH ?>">Confirmer ma présence</a>
      </div>
      <?php endif ?>
      <?php if ($post['slug'] === RI_COLLECTION_SLUG): ?>
      <div class="news-article-actions">
        <a class="news-button" href="tel:+2250702886260">Contribuer au +225 07 02 88 62 60</a>
        <a class="news-button news-button-secondary" href="https://www.instagram.com/p/DgYT_mCxl1y/" target="_blank" rel="noopener noreferrer">Voir sur Instagram</a>
      </div>
      <?php endif ?>
      <?php if ($zone && $zone['listed']): ?>
      <a href="<?= $e(ri_zone_path($zone['slug'])) ?>#actualites">Voir les autres actualités de <?= $e($zone['name']) ?></a>
      <?php endif ?>
      <div class="news-share">
        <label for="share-link">Lien de l’article</label>
        <div class="news-share-controls">
          <input id="share-link" type="url" value="<?= $e($shareUrl) ?>" readonly>
          <button class="news-button" type="button" data-copy-link>Copier le lien</button>
        </div>
        <p data-copy-status role="status"></p>
      </div>
    </div>
  </div>

  <?php if ($extraPhotos): ?>
  <section class="news-gallery" aria-label="Autres photos">
    <?php foreach ($extraPhotos as $position): ?>
    <figure><img src="<?= $e(ri_photo_path($post, (int) $position)) ?>" alt="<?= $e($post['title']) ?>, photo <?= (int) $position ?>" loading="lazy"></figure>
    <?php endforeach ?>
  </section>
  <?php endif ?>
</article>
<?php ri_foot();
