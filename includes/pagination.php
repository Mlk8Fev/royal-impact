<?php
declare(strict_types=1);

function ri_page_number(int $lastPage): int
{
    return max(1, min($lastPage, filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1));
}

function ri_pagination(int $page, int $lastPage, callable $url, string $label): void
{
    if ($lastPage <= 1) {
        return;
    }
    $pages = array_unique([1, ...range(max(1, $page - 1), min($lastPage, $page + 1)), $lastPage]);
    $previous = 0;
    ?>
    <nav class="news-pages" aria-label="<?= ri_escape($label) ?>">
      <?php if ($page > 1): ?><a href="<?= ri_escape($url($page - 1)) ?>" rel="prev">Précédente</a><?php endif ?>
      <?php foreach ($pages as $number): ?>
        <?php if ($number > $previous + 1): ?><span class="pagination-gap" aria-hidden="true">…</span><?php endif ?>
        <?php if ($number === $page): ?>
          <span aria-current="page" aria-label="Page <?= $number ?> sur <?= $lastPage ?>"><?= $number ?></span>
        <?php else: ?>
          <a href="<?= ri_escape($url($number)) ?>" aria-label="Page <?= $number ?>"><?= $number ?></a>
        <?php endif ?>
        <?php $previous = $number; ?>
      <?php endforeach ?>
      <?php if ($page < $lastPage): ?><a href="<?= ri_escape($url($page + 1)) ?>" rel="next">Suivante</a><?php endif ?>
    </nav>
    <?php
}
