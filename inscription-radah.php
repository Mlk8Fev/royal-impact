<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/news-layout.php';

ri_session();
$db = ri_db();
$event = ri_find_post($db, RI_SEED_SLUG);
$ready = $event && ri_rsvp_ready($db);
$transportReady = RI_RADAH_TRANSPORT_OPEN && $ready && ri_rsvp_transport_ready($db);
$transportPoster = 'images/actualites/radah-transport.jpg';
$error = '';
if (!$ready) {
    http_response_code(503);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        ri_check_csrf();
        if (ri_field('website') === '') {
            ri_rsvp_register($db, (int) $event['id'], $transportReady);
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
<section class="container news-list radah-registration">
  <a class="news-back" href="<?= $e(ri_article_path(RI_SEED_SLUG)) ?>">Retour à l’événement RADAH</a>
  <div class="radah-registration-layout">
    <header class="news-intro radah-event-details">
      <h1><?= $registered ? 'Inscription enregistrée' : 'S’inscrire à RADAH' ?></h1>
      <?php if ($event): ?>
      <?php ri_event_facts($event); ?>
      <?php if ($transportReady): ?>
      <section class="radah-transport-rates" aria-labelledby="radah-transport-title">
        <h2 id="radah-transport-title">Tarifs du transport</h2>
        <dl>
          <?php foreach (RI_RADAH_TRANSPORT as [$departure, $trip, $amount]): ?>
          <div>
            <dt><?= $e($trip === 'Retour simple' ? $trip : $departure) ?>
              <small><?= $e($trip === 'Retour simple' ? $departure : $trip) ?></small>
            </dt>
            <dd><?= $e(number_format($amount, 0, ',', ' ')) ?> FCFA</dd>
          </div>
          <?php endforeach ?>
        </dl>
        <?php if (is_file(__DIR__ . '/' . $transportPoster)): ?>
        <a class="radah-transport-poster" href="<?= $e($transportPoster) ?>">
          <img src="<?= $e($transportPoster) ?>" alt="Affiche du transport RADAH" loading="lazy">
        </a>
        <?php endif ?>
      </section>
      <?php endif ?>
      <img class="radah-event-poster" src="<?= $e(ri_photo_path($event)) ?>" width="1024" height="1280"
           alt="Affiche officielle de RADAH, quatrième édition, Lumière des nations" decoding="async">
      <?php endif ?>
    </header>
    <div class="radah-registration-panel">
      <?php ri_radah_transport_notice(); ?>
      <?php if (!$ready): ?>
      <p class="news-alert" role="status">Les inscriptions sont momentanément indisponibles. Réessaie plus tard.</p>
      <?php elseif ($registered): ?>
      <div class="news-form">
        <p role="status">Merci, ton inscription à RADAH a bien été enregistrée.</p>
        <a class="news-button news-button-secondary" href="<?= $e(ri_article_path(RI_SEED_SLUG)) ?>">Voir les détails de RADAH</a>
      </div>
      <?php else: ?>
      <?php if ($error): ?><p class="news-alert news-alert-error" role="alert"><?= $e($error) ?></p><?php endif ?>
      <form class="news-form radah-rsvp" method="post" action="<?= RI_INVITATION_PATH ?>" aria-labelledby="radah-form-title">
        <h2 id="radah-form-title">Tes coordonnées</h2>
        <input type="hidden" name="csrf" value="<?= $e(ri_csrf()) ?>">
        <label hidden>Site web <input name="website" tabindex="-1" autocomplete="off"></label>
        <div class="radah-rsvp-name">
          <label>Nom <input name="last_name" autocomplete="family-name" maxlength="80" required value="<?= $e(ri_field('last_name')) ?>"></label>
          <label>Prénom <input name="first_name" autocomplete="given-name" maxlength="80" required value="<?= $e(ri_field('first_name')) ?>"></label>
        </div>
        <label>Contact
          <input name="contact" maxlength="150" required value="<?= $e(ri_field('contact')) ?>" aria-describedby="rsvp-contact-hint">
          <small id="rsvp-contact-hint">Numéro de téléphone ou adresse e-mail.</small>
        </label>
        <label>Lieu de résidence
          <input name="residence" maxlength="120" required value="<?= $e(ri_field('residence')) ?>">
          <small>Indique ta commune ou ta ville.</small>
        </label>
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
        <?php if ($transportReady): ?>
        <fieldset class="rsvp-transport">
          <legend>Souhaites-tu réserver un transport payant ?</legend>
          <div class="rsvp-attendance rsvp-transport-choices">
            <label>
              <input type="radio" name="transport" value="yes" required <?= ri_field('transport') === 'yes' ? 'checked' : '' ?>>
              <span>Oui</span>
            </label>
            <label>
              <input type="radio" name="transport" value="no" required <?= ri_field('transport') === 'no' ? 'checked' : '' ?>>
              <span>Non</span>
            </label>
          </div>
          <div class="rsvp-transport-route">
            <label>Ton point de départ ou type de trajet
              <select name="transport_option">
                <option value="">Choisis une option</option>
                <?php foreach (array_keys(RI_RADAH_TRANSPORT) as $key): ?>
                <option value="<?= $e($key) ?>" <?= ri_field('transport_option') === $key ? 'selected' : '' ?>>
                  <?= $e(ri_rsvp_transport_label($key)) ?>
                </option>
                <?php endforeach ?>
              </select>
            </label>
          </div>
          <p class="rsvp-transport-note">Si tu réserves un trajet, un administrateur te contactera pour le paiement après ton inscription.</p>
        </fieldset>
        <?php endif ?>
        <button class="news-button" type="submit">Enregistrer mon choix</button>
        <p class="news-summary">Royal Impact utilise ces informations pour organiser RADAH et te recontacter au sujet de l’événement.</p>
      </form>
      <?php endif ?>
    </div>
  </div>
</section>
<?php ri_foot(); ?>
