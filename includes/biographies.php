<?php
declare(strict_types=1);

function ri_biographies(): array
{
    static $content;

    return $content ??= json_decode(
        file_get_contents(__DIR__ . '/../data/biographies.json'),
        true,
        512,
        JSON_THROW_ON_ERROR
    );
}

function ri_bio_image(array $image, bool $priority = false): void
{
    $e = 'ri_escape';
    ?>
    <img src="<?= $e($image['src']) ?>" width="<?= (int) $image['width'] ?>" height="<?= (int) $image['height'] ?>"
         alt="<?= $e($image['alt']) ?>" <?= $priority ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"' ?>>
    <?php
}

function ri_bio_gallery(array $photos, string $title): void
{
    if (!$photos) {
        return;
    }
    $e = 'ri_escape';
    ?>
    <section class="bio-section">
      <h2><?= $e($title) ?></h2>
      <div class="bio-gallery">
        <?php foreach ($photos as $photo): ?>
        <a href="<?= $e($photo['src']) ?>"><?php ri_bio_image($photo) ?></a>
        <?php endforeach ?>
      </div>
    </section>
    <?php
}
