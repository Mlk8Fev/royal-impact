<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/news-layout.php';
require __DIR__ . '/includes/biographies.php';

$listedSlugs = ri_db()->query('SELECT slug FROM zones WHERE listed = 1')->fetchAll(PDO::FETCH_COLUMN);
$profiles = array_intersect_key(ri_biographies()['zones'], array_fill_keys($listedSlugs, true));
$e = 'ri_escape';
ri_head('Zones d’impact', 'Découvre les zones d’impact de Royal Impact et suis leurs actualités locales.', 'zones');
?>
<section class="container bio-page">
  <header class="news-intro">
    <h1>Zones d’impact</h1>
    <p>Découvre les équipes et les actualités de Royal Impact près de chez toi.</p>
  </header>

  <?php if ($profiles): ?>
  <div class="bio-directory">
    <?php foreach ($profiles as $slug => $profile): ?>
      <?php $picture = $profile['photos'][0] ?? $profile['logo'] ?? null; ?>
      <article class="bio-directory-card">
        <a href="<?= $e(ri_zone_path($slug)) ?>">
          <div class="bio-directory-picture<?= empty($profile['photos']) ? ' is-logo' : '' ?>">
            <?php if ($picture) { ri_bio_image($picture); } ?>
          </div>
          <div class="bio-directory-label">
            <h2><?= $e($profile['title']) ?></h2>
            <p><?= $e($profile['group']) ?></p>
          </div>
        </a>
      </article>
    <?php endforeach ?>
  </div>
  <?php endif ?>
</section>
<?php ri_foot();
