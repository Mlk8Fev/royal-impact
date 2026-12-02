<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/news-layout.php';
require __DIR__ . '/includes/biographies.php';

$leader = ri_biographies()['leader'];
$e = 'ri_escape';

ri_head('Notre leader — Richness Bamba', $leader['lead'], 'vision');
?>
<div class="container bio-page leader-page">
  <header class="bio-hero leader-hero">
    <div class="bio-hero-text">
      <p class="bio-label">Notre leader</p>
      <h1><?= $e($leader['name']) ?></h1>
      <p class="bio-role"><?= $e($leader['role']) ?></p>
      <p class="bio-lead"><?= $e($leader['lead']) ?></p>
      <a class="news-button news-button-secondary" href="#parcours">Découvrir son parcours</a>
    </div>
    <figure class="bio-feature leader-portrait">
      <?php ri_bio_image($leader['photos'][0], true) ?>
    </figure>
  </header>

  <section class="bio-section leader-story" id="parcours">
    <h2>Son parcours</h2>
    <div class="leader-chapters">
      <?php foreach ($leader['sections'] as [$heading, $paragraph]): ?>
      <section class="leader-chapter">
        <h3><?= $e($heading) ?></h3>
        <div>
          <p><?= $e($paragraph) ?></p>
          <?php if ($heading === 'Engagement social'): ?>
          <a href="ADN.php">Découvrir l’Arche de Noé</a>
          <?php endif ?>
        </div>
      </section>
      <?php endforeach ?>
    </div>
  </section>

  <?php ri_bio_gallery(array_slice($leader['photos'], 1), 'Richness Bamba en images') ?>
</div>
<?php ri_foot();
