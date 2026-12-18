<?php
declare(strict_types=1);

$path = ri_admin_path('invitations');
?>
<header class="admin-view-heading admin-heading-with-action">
  <h1>Inscriptions RADAH</h1>
  <?php if ($rsvpReady): ?>
  <a class="news-button" href="<?= $e($rsvpPath . '&export=pdf') ?>">Exporter <?= $rsvpTrip === 'all' ? 'en PDF' : 'la sélection en PDF' ?></a>
  <?php endif ?>
</header>
<?php if ($rsvpReady): ?>
<div class="rsvp-filter-bar">
  <h2 id="rsvp-trip-label">Filtrer par trajet</h2>
  <nav class="rsvp-trip-filters" aria-labelledby="rsvp-trip-label">
    <?php foreach (RI_RADAH_TRIP_FILTERS as $trip => $label): ?>
    <a href="<?= $e($path . ($trip === 'all' ? '' : '&trajet=' . rawurlencode($trip))) ?>"
       <?= $trip === $rsvpTrip ? 'aria-current="true"' : '' ?>><?= $e($label) ?></a>
    <?php endforeach ?>
  </nav>
  <div class="rsvp-trip-exports">
    <h2 id="rsvp-export-label">Fiches de transport (PDF)</h2>
    <div class="rsvp-trip-filters" role="group" aria-labelledby="rsvp-export-label">
      <?php foreach (['transport', ...RI_RADAH_PAID_TRIPS] as $trip): ?>
      <a href="<?= $e($path . '&trajet=' . rawurlencode($trip) . '&export=pdf') ?>">
        <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
        <?= $e($trip === 'transport' ? 'Fiche complète' : RI_RADAH_TRIP_FILTERS[$trip]) ?>
      </a>
      <?php endforeach ?>
    </div>
  </div>
</div>
<dl class="rsvp-stats">
  <div><dt>Inscriptions</dt><dd><?= $rsvpTotal ?></dd></div>
  <div><dt>Confirmées à 100 %</dt><dd><?= (int) $rsvpStats['confirmed'] ?></dd></div>
  <div><dt>Hésitantes</dt><dd><?= (int) $rsvpStats['tentative'] ?></dd></div>
</dl>
<?php endif ?>
<?php if (!$rsvpReady): ?>
<p class="news-alert">Le suivi des inscriptions sera disponible après l’installation de la table MySQL des invitations.</p>
<?php elseif (!$registrations): ?>
<p class="admin-card" id="liste-inscrits"><?= $rsvpTrip === 'all' ? 'Aucune inscription pour le moment.' : 'Aucun participant pour ce type de trajet.' ?></p>
<?php else: ?>
<section class="admin-card" id="liste-inscrits" aria-label="Liste des inscriptions">
  <ul class="admin-account-list">
    <?php foreach ($registrations as $row): ?>
    <li>
      <div>
        <strong><?= $e($row['first_name'] . ' ' . $row['last_name']) ?></strong>
        <span class="rsvp-badge rsvp-badge-<?= $e($row['attendance']) ?>"><?= $e(ri_rsvp_attendance_label($row['attendance'])) ?></span>
        <p><?= $e($row['residence']) ?> · <?= $e(ri_date($row['registered_at'])) ?></p>
        <?php $contactUrl = str_contains($row['contact'], '@')
            ? 'mailto:' . str_replace('%40', '@', rawurlencode($row['contact']))
            : 'tel:' . $row['contact']; ?>
        <a href="<?= $e($contactUrl) ?>"><?= $e($row['contact']) ?></a>
        <p>Transport : <?= $e(ri_rsvp_transport_label($row['transport_option'])) ?></p>
      </div>
      <form class="admin-rsvp-contact" method="post" action="<?= $e($rsvpPath . '&page=' . $rsvpPage) ?>">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">
        <input type="hidden" name="action" value="rsvp-contacted">
        <input type="hidden" name="registration" value="<?= (int) $row['id'] ?>">
        <input type="hidden" name="contacted" value="<?= $row['contacted_at'] ? '0' : '1' ?>">
        <span><?= $row['contacted_at'] ? 'Contacté' : 'À contacter' ?></span>
        <button class="news-button news-button-secondary" type="submit"><?= $row['contacted_at'] ? 'Repasser à « À contacter »' : 'Marquer comme contacté' ?></button>
      </form>
    </li>
    <?php endforeach ?>
  </ul>
  <?php $rsvpStart = ($rsvpPage - 1) * $rsvpLimit + 1; ?>
  <footer class="rsvp-pagination">
    <p>Inscriptions <?= $rsvpStart ?> à <?= $rsvpStart + count($registrations) - 1 ?> sur <?= $rsvpTotal ?></p>
    <?php ri_pagination(
        $rsvpPage,
        $rsvpLastPage,
        static fn (int $number): string => $rsvpPath . '&page=' . $number . '#liste-inscrits',
        'Pagination des inscriptions'
    ); ?>
  </footer>
</section>
<?php endif; ?>
