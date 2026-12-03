<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/news-layout.php';
require __DIR__ . '/includes/biographies.php';

$db = ri_db();
$slug = $_GET['slug'] ?? '';
$zone = is_string($slug) && strlen($slug) <= 120 ? ri_zone_find($db, $slug) : null;
if (!$zone || !$zone['listed']) {
    http_response_code(404);
    ri_head('Zone introuvable', 'Cette zone d’impact n’existe pas.', 'zones');
    ?>
    <section class="container news-intro">
      <h1>Zone introuvable</h1>
      <a class="news-button" href="zones.php">Voir les zones d’impact</a>
    </section>
    <?php ri_foot();
    exit;
}

$pageSize = 9;
$count = $db->prepare('SELECT COUNT(*) FROM posts WHERE zone_slug = ?');
$count->execute([$zone['slug']]);
$lastPage = max(1, (int) ceil((int) $count->fetchColumn() / $pageSize));
$page = ri_page_number($lastPage);
$query = $db->prepare('SELECT id, slug, category, title, summary, zone, event_date, published_at FROM posts WHERE zone_slug = ? ORDER BY published_at DESC, id DESC LIMIT ? OFFSET ?');
$query->bindValue(1, $zone['slug']);
$query->bindValue(2, $pageSize, PDO::PARAM_INT);
$query->bindValue(3, ($page - 1) * $pageSize, PDO::PARAM_INT);
$query->execute();
$posts = $query->fetchAll();
$galleryQuery = $db->prepare('SELECT posts.id, posts.slug, posts.title, photos.position FROM photos JOIN posts ON posts.id = photos.post_id WHERE posts.zone_slug = ? ORDER BY posts.published_at DESC, posts.id DESC, photos.position LIMIT 6');
$galleryQuery->execute([$zone['slug']]);
$publicationPhotos = $galleryQuery->fetchAll();
$path = ri_zone_path($zone['slug']);
$profile = ri_biographies()['zones'][$zone['slug']] ?? [];
$photos = $profile['photos'] ?? [];
$title = $profile['title'] ?? $zone['name'];
$group = $profile['group'] ?? ($zone['country'] === 'Autres zones' ? 'Zone d’impact' : $zone['country']);
$lead = $profile['lead'] ?? $zone['description'];
$e = 'ri_escape';

ri_head('Zone d’impact ' . $title, $lead ?: 'Présentation et actualités de Royal Impact à ' . $title . '.', 'zones');
?>
<div class="container bio-page">
  <a class="news-back" href="zones.php">Toutes les zones d’impact</a>
  <header class="bio-hero">
    <div class="bio-hero-text">
      <?php if (!empty($profile['logo']) && ($photos || $zone['has_cover'])): ?>
      <div class="bio-logo"><?php ri_bio_image($profile['logo']) ?></div>
      <?php endif ?>
      <p class="bio-label">Royal Impact · <?= $e($group) ?></p>
      <h1><?= $e($title) ?></h1>
      <?php if ($lead): ?><p class="bio-lead"><?= nl2br($e($lead), false) ?></p><?php endif ?>
      <div class="bio-actions">
        <?php if (!empty($profile['whatsapp'])): ?>
        <a class="news-button" href="<?= $e($profile['whatsapp']) ?>" target="_blank" rel="noopener noreferrer">Rejoindre la zone sur WhatsApp</a>
        <?php endif ?>
        <a class="news-button news-button-secondary" href="#actualites">Actualités de la zone</a>
      </div>
    </div>
    <figure class="bio-feature<?= (!$zone['has_cover'] && !$photos && !empty($profile['logo'])) ? ' bio-feature-logo' : '' ?>">
      <?php if ($zone['has_cover']): ?>
      <img src="<?= $e(ri_zone_cover($zone)) ?>" alt="<?= $e('Photo de la zone ' . $title) ?>" fetchpriority="high">
      <?php elseif ($photos): ?>
      <?php ri_bio_image($photos[0], true) ?>
      <?php elseif (!empty($profile['logo'])): ?>
      <?php ri_bio_image($profile['logo'], true) ?>
      <?php else: ?>
      <img src="<?= $e(ri_zone_cover($zone)) ?>" alt="">
      <?php endif ?>
    </figure>
  </header>

  <?php if (!empty($profile['facts'])): ?>
  <dl class="bio-facts">
    <?php foreach ($profile['facts'] as [$label, $value]): ?>
    <div><dt><?= $e($label) ?></dt><dd><?= $e($value) ?></dd></div>
    <?php endforeach ?>
  </dl>
  <?php endif ?>

  <?php if ($profile && (!empty($profile['bio']) || !empty($profile['quote']) || $zone['description'])): ?>
  <section class="bio-section bio-introduction">
    <h2>La vision de la zone</h2>
    <div>
      <?php foreach ($profile['bio'] ?? [] as $paragraph): ?><p><?= $e($paragraph) ?></p><?php endforeach ?>
      <?php if ($zone['description']): ?><p><?= nl2br($e($zone['description']), false) ?></p><?php endif ?>
      <?php if (!empty($profile['quote'])): ?>
      <blockquote>
        <p>« <?= $e($profile['quote'][0]) ?> »</p>
        <cite><?= $e($profile['quote'][1]) ?></cite>
      </blockquote>
      <?php endif ?>
    </div>
  </section>
  <?php endif ?>

  <?php if (!empty($profile['team']) || !empty($profile['families'])): ?>
  <div class="bio-people">
    <?php if (!empty($profile['team'])): ?>
    <section>
      <h2>Les responsables</h2>
      <ul>
        <?php foreach ($profile['team'] as [$name, $role]): ?>
        <li><strong><?= $e($name) ?></strong><span><?= $e($role) ?></span></li>
        <?php endforeach ?>
      </ul>
    </section>
    <?php endif ?>
    <?php if (!empty($profile['families'])): ?>
    <section>
      <h2>Les familles d’impact</h2>
      <ul>
        <?php foreach ($profile['families'] as [$name, $members]): ?>
        <li><strong><?= $e($name) ?></strong><span><?= (int) $members ?> membres</span></li>
        <?php endforeach ?>
      </ul>
    </section>
    <?php endif ?>
  </div>
  <?php endif ?>

  <?php ri_bio_gallery($zone['has_cover'] ? $photos : array_slice($photos, 1), 'La zone en photos') ?>

  <section class="bio-section" id="actualites">
    <h2>Actualités de la zone</h2>
    <?php if ($posts): ?>
    <div class="news-grid">
      <?php foreach ($posts as $post) { ri_post_card($post, false); } ?>
    </div>
    <?php else: ?>
    <p class="news-summary">Cette zone n’a pas encore publié d’actualité.</p>
    <?php endif ?>
    <?php ri_pagination($page, $lastPage, static fn (int $number): string => $path . '&page=' . $number . '#actualites', 'Pagination de la zone'); ?>
  </section>

  <?php if ($publicationPhotos): ?>
  <section class="bio-section">
    <h2>Photos des publications</h2>
    <div class="bio-gallery">
      <?php foreach ($publicationPhotos as $photo): ?>
      <a href="<?= $e(ri_article_path($photo['slug'])) ?>">
        <img src="<?= $e(ri_photo_path($photo, (int) $photo['position'])) ?>" loading="lazy" alt="<?= $e($photo['title'] . ', photo ' . $photo['position']) ?>">
      </a>
      <?php endforeach ?>
    </div>
  </section>
  <?php endif ?>
</div>
<dialog class="zone-lightbox" aria-label="Photos de la zone" data-zone-lightbox>
  <div class="zone-lightbox-content">
    <button type="button" class="zone-lightbox-close" aria-label="Fermer la photo" autofocus>×</button>
    <img alt="">
    <div class="zone-lightbox-nav">
      <button type="button" aria-label="Photo précédente" data-lightbox-prev>←</button>
      <span role="status" data-lightbox-count></span>
      <button type="button" aria-label="Photo suivante" data-lightbox-next>→</button>
    </div>
  </div>
</dialog>
<script src="js/zone-lightbox.js" defer></script>
<?php ri_foot();
