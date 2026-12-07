<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/news-layout.php';

ri_session();
$db = ri_db();
$event = ri_find_post($db, RI_SEED_SLUG);
$ready = $event && ri_rsvp_ready($db);
$error = '';
if (!$ready) {
    http_response_code(503);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        ri_check_csrf();
        if (ri_field('website') === '') {
            ri_rsvp_register($db, (int) $event['id']);
        }
        $_SESSION['radah_registered'] = true;
        header('Location: ' . RI_INVITATION_PATH, true, 303);
        exit;
    } catch (DomainException $exception) {
        if (http_response_code() !== 403) {
            http_response_code(422);
        }
        $error = $exception->getMessage();
    }
}

$registered = !empty($_SESSION['radah_registered']);
unset($_SESSION['radah_registered']);
$e = 'ri_escape';
ri_head('Inscription à RADAH', 'Confirme ta présence à RADAH, quatrième édition.', canonicalPath: RI_INVITATION_PATH);
?>
<section class="container news-list">
  <a class="news-back" href="<?= $e(ri_article_path(RI_SEED_SLUG)) ?>">Retour à l’événement RADAH</a>
  <header class="news-intro">
    <h1><?= $registered ? 'Inscription enregistrée' : 'S’inscrire à RADAH' ?></h1>
    <?php if ($event): ?><?php ri_event_facts($event); ?><?php endif ?>
  </header>
  <?php if (!$ready): ?>
  <p class="news-alert" role="status">Les inscriptions sont momentanément indisponibles. Réessaie plus tard.</p>
  <?php elseif ($registered): ?>
  <p class="news-alert" role="status">Merci, ton inscription à RADAH a bien été enregistrée.</p>
  <a class="news-button news-button-secondary" href="<?= $e(ri_article_path(RI_SEED_SLUG)) ?>">Voir les détails de RADAH</a>
  <?php else: ?>
  <?php if ($error): ?><p class="news-alert news-alert-error" role="alert"><?= $e($error) ?></p><?php endif ?>
  <form class="news-form radah-rsvp" method="post" action="<?= RI_INVITATION_PATH ?>">
    <input type="hidden" name="csrf" value="<?= $e(ri_csrf()) ?>">
    <label hidden>Site web <input name="website" tabindex="-1" autocomplete="off"></label>
    <label>Nom <input name="last_name" autocomplete="family-name" maxlength="80" required value="<?= $e(ri_field('last_name')) ?>"></label>
    <label>Prénom <input name="first_name" autocomplete="given-name" maxlength="80" required value="<?= $e(ri_field('first_name')) ?>"></label>
    <label>Contact
      <input name="contact" maxlength="150" required value="<?= $e(ri_field('contact')) ?>" aria-describedby="rsvp-contact-hint">
      <small id="rsvp-contact-hint">Numéro de téléphone ou adresse e-mail.</small>
    </label>
    <label>Lieu de résidence
      <input name="residence" maxlength="120" required value="<?= $e(ri_field('residence')) ?>">
      <small>Indique ta commune ou ta ville.</small>
    </label>
    <p class="news-summary">Royal Impact utilise ces informations pour organiser RADAH et te recontacter au sujet de l’événement.</p>
    <fieldset class="rsvp-attendance">
      <legend>Ta présence à RADAH</legend>
      <label>
        <input type="radio" name="attendance" value="confirmed" required <?= ri_field('attendance') === 'confirmed' ? 'checked' : '' ?>>
        <span>Je confirme entièrement ma présence</span>
      </label>
      <label>
        <input type="radio" name="attendance" value="tentative" required <?= ri_field('attendance') === 'tentative' ? 'checked' : '' ?>>
        <span>Je m’inscris sans confirmer à 100 %</span>
      </label>
    </fieldset>
    <button class="news-button" type="submit">Enregistrer mon choix</button>
  </form>
  <?php endif ?>
</section>
<?php ri_foot(); ?>
