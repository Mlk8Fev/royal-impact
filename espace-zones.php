<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/admin-layout.php';
require __DIR__ . '/includes/admin-accounts.php';

ri_session();
$db = ri_db();
$leader = null;
if (isset($_SESSION['leader_id'])) {
    $account = $db->prepare('SELECT l.id, l.username, COALESCE(z.name, l.zone) AS zone, l.role, l.zone_slug FROM leaders l LEFT JOIN zones z ON l.zone_slug = z.slug WHERE l.id = ?');
    $account->execute([$_SESSION['leader_id']]);
    $leader = $account->fetch() ?: null;
}
$localSetup = PHP_SAPI === 'cli-server'
    && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
    && preg_match('/\A(?:localhost|127\.0\.0\.1|\[::1\])(?::[0-9]+)?\z/i', $_SERVER['HTTP_HOST'] ?? '');
$setupToken = ri_config()['setup_token'] ?? '';
$secureSetup = ri_is_https() && is_string($setupToken) && preg_match('/\A[a-f0-9]{64}\z/i', $setupToken);
$canSetup = ($localSetup || $secureSetup) && !ri_has_admin($db);

$actionViews = [
    'publish' => 'nouvelle',
    'update-zone' => 'zone',
    'create-leader' => 'responsables',
    'edit-leader' => 'responsables',
    'delete-leader' => 'responsables',
    'rsvp-contacted' => 'invitations',
];
$accountId = (int) (filter_input(INPUT_GET, 'compte', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0);
$rsvpTrip = $_GET['trajet'] ?? 'all';
if (!is_string($rsvpTrip) || !isset(RI_RADAH_TRIP_FILTERS[$rsvpTrip])) {
    $rsvpTrip = 'all';
}
$rsvpPath = ri_admin_path('invitations') . ($rsvpTrip === 'all' ? '' : '&trajet=' . rawurlencode($rsvpTrip));
$error = '';
$action = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = ri_field('action');
    try {
        if ($_POST === [] && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            throw new DomainException('L’envoi est trop volumineux. Chaque photo doit peser 2 Mo maximum.');
        }
        ri_check_csrf();
        if ($canSetup && $action === 'setup') {
            if (!$localSetup && !hash_equals($setupToken, ri_field('setup_token'))) {
                http_response_code(403);
                throw new DomainException('Le code d’installation est incorrect.');
            }
            $username = ri_field('username');
            ri_create_account($db, $username, ri_field('zone'), is_string($_POST['password'] ?? null) ? $_POST['password'] : '', 'admin');
            $_SESSION['notice'] = 'Compte administrateur créé. Connecte-toi pour publier.';
        } elseif (!$leader && !$canSetup && $action === 'login') {
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $account = ri_login($db, ri_field('username'), $password);
            if (!$account) {
                throw new DomainException('Identifiant ou mot de passe incorrect.');
            }
            session_regenerate_id(true);
            $_SESSION = ['leader_id' => (int) $account['id']];
        } elseif ($leader && $action === 'logout') {
            $_SESSION = [];
            session_regenerate_id(true);
        } elseif ($leader && $action === 'publish') {
            $_SESSION['published'] = ri_publish($db, $leader);
        } elseif ($leader && $action === 'update-zone') {
            ri_update_zone($db, $leader);
            $_SESSION['notice'] = 'La présentation de ta zone a été mise à jour.';
        } elseif ($leader && $leader['role'] === 'admin' && $action === 'create-leader') {
            ri_create_account($db, ri_field('username'), ri_field('zone'), is_string($_POST['password'] ?? null) ? $_POST['password'] : '');
            $_SESSION['notice'] = 'Compte de zone créé.';
        } elseif ($leader && $leader['role'] === 'admin' && $action === 'edit-leader') {
            ri_edit_responsable($db, $accountId, ri_field('username'), ri_field('zone'), is_string($_POST['password'] ?? null) ? $_POST['password'] : '');
            $_SESSION['notice'] = 'Compte de zone mis à jour.';
        } elseif ($leader && $leader['role'] === 'admin' && $action === 'delete-leader') {
            ri_delete_responsable($db, $accountId);
            $_SESSION['notice'] = 'Compte supprimé. Ses publications restent en ligne.';
        } elseif ($leader && $action === 'rsvp-contacted') {
            $event = ri_find_post($db, RI_SEED_SLUG);
            $contacted = ri_field('contacted');
            $id = filter_input(INPUT_POST, 'registration', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$event || !$id || !in_array($contacted, ['0', '1'], true) || !ri_rsvp_ready($db)) {
                throw new DomainException('Impossible de mettre à jour cette inscription.');
            }
            $update = $db->prepare('UPDATE event_rsvps SET contacted_at = CASE WHEN ? = 1 THEN COALESCE(contacted_at, UTC_TIMESTAMP()) ELSE NULL END WHERE id = ? AND post_id = ?');
            $update->execute([(int) $contacted, $id, $event['id']]);
        } else {
            http_response_code(403);
            throw new DomainException('Connecte-toi avec un compte autorisé.');
        }

        $destination = $action === 'publish' ? 'publications' : ($actionViews[$action] ?? 'accueil');
        $location = ri_admin_path($destination);
        if ($action === 'rsvp-contacted') {
            $location = $rsvpPath . '&page=' . max(1, (int) filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT)) . '#liste-inscrits';
        }
        header('Location: ' . $location, true, 303);
        exit;
    } catch (DomainException $problem) {
        if (http_response_code() !== 403) {
            http_response_code(422);
        }
        $error = $problem->getMessage();
    }
}

$notice = $_SESSION['notice'] ?? '';
$published = $_SESSION['published'] ?? null;
unset($_SESSION['notice'], $_SESSION['published']);
$csrf = ri_escape(ri_csrf());
$e = 'ri_escape';
$oldPost = static fn (string $name): string => $action === 'publish' ? ri_escape(ri_field($name)) : '';
$isEvent = ri_field('category') === 'event';
$myZone = $leader && $leader['zone_slug'] ? ri_zone_find($db, $leader['zone_slug']) : null;
$myZoneUrl = $myZone && $myZone['listed'] ? ri_zone_path($myZone['slug']) : null;
$isAdmin = $leader && $leader['role'] === 'admin';
$views = ri_admin_views($myZoneUrl !== null, $isAdmin);
$requestedView = $actionViews[$action] ?? ($_GET['vue'] ?? '');
$view = $leader && is_string($requestedView) && isset($views[$requestedView]) ? $requestedView : 'accueil';
$exportRsvp = ($_GET['export'] ?? '') === 'pdf';
if ($exportRsvp && $view !== 'invitations') {
    http_response_code(403);
    exit('Connecte-toi pour accéder aux inscriptions.');
}
if ($view === 'invitations') {
    $event = ri_find_post($db, RI_SEED_SLUG);
    $rsvpReady = $event && ri_rsvp_ready($db);
    if ($rsvpReady) {
        $transportColumn = ri_rsvp_transport_ready($db) ? 'transport_option' : 'NULL';
        $where = ' WHERE post_id = ?';
        $parameters = [(int) $event['id']];
        $tripOptions = match ($rsvpTrip) {
            'transport' => ['aller-simple', ...array_keys(RI_RADAH_TRANSPORT)],
            'aller-simple', 'retour-simple' => [$rsvpTrip],
            'aller-retour' => array_keys(array_filter(
                RI_RADAH_TRANSPORT,
                static fn (array $option): bool => $option[1] === 'Aller-retour'
            )),
            default => [],
        };
        if ($tripOptions) {
            $where .= ' AND ' . $transportColumn . ' IN (' . implode(', ', array_fill(0, count($tripOptions), '?')) . ')';
            array_push($parameters, ...$tripOptions);
        } elseif ($rsvpTrip === 'sans-transport') {
            $where .= " AND ($transportColumn IS NULL OR $transportColumn = 'none')";
        }

        $count = $db->prepare('SELECT attendance, COUNT(*) AS total FROM event_rsvps' . $where . ' GROUP BY attendance');
        $count->execute($parameters);
        $rsvpStats = array_replace(['confirmed' => 0, 'tentative' => 0], $count->fetchAll(PDO::FETCH_KEY_PAIR));
        $rsvpTotal = array_sum($rsvpStats);
        $rsvpLimit = 10;
        $rsvpLastPage = max(1, (int) ceil($rsvpTotal / $rsvpLimit));
        $rsvpPage = ri_page_number($rsvpLastPage);
        $order = $exportRsvp && $rsvpTrip === 'transport'
            ? " ORDER BY CASE $transportColumn WHEN 'aller-simple' THEN 2 WHEN 'retour-simple' THEN 3 ELSE 1 END, id DESC"
            : ' ORDER BY id DESC';
        $sql = 'SELECT id, first_name, last_name, contact, residence, attendance, registered_at, contacted_at, '
               . $transportColumn . ' AS transport_option FROM event_rsvps' . $where . $order;
        $query = $db->prepare($exportRsvp ? $sql : $sql . ' LIMIT ? OFFSET ?');
        foreach ($parameters as $index => $parameter) {
            $query->bindValue($index + 1, $parameter, is_int($parameter) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        if (!$exportRsvp) {
            $query->bindValue(count($parameters) + 1, $rsvpLimit, PDO::PARAM_INT);
            $query->bindValue(count($parameters) + 2, ($rsvpPage - 1) * $rsvpLimit, PDO::PARAM_INT);
        }
        $query->execute();
        if ($exportRsvp) {
            require __DIR__ . '/includes/invitations-pdf.php';
            ri_download_rsvp_pdf($query, $rsvpStats, $rsvpTrip);
        }
        $registrations = $query->fetchAll();
    } elseif ($exportRsvp) {
        http_response_code(503);
        exit('L’export des inscriptions est indisponible.');
    }
}
$recent = [];
$publicationPage = $publicationLastPage = 1;
if ($leader && in_array($view, ['accueil', 'publications'], true)) {
    $limit = $view === 'accueil' ? 4 : 12;
    if ($view === 'publications') {
        $count = $db->prepare('SELECT COUNT(*) FROM posts WHERE leader_id = ?');
        $count->execute([$leader['id']]);
        $publicationLastPage = max(1, (int) ceil((int) $count->fetchColumn() / $limit));
        $publicationPage = ri_page_number($publicationLastPage);
    }
    $recentQuery = $db->prepare('SELECT title, slug, published_at FROM posts WHERE leader_id = ? ORDER BY published_at DESC, id DESC LIMIT ? OFFSET ?');
    $recentQuery->bindValue(1, (int) $leader['id'], PDO::PARAM_INT);
    $recentQuery->bindValue(2, $limit, PDO::PARAM_INT);
    $recentQuery->bindValue(3, ($publicationPage - 1) * $limit, PDO::PARAM_INT);
    $recentQuery->execute();
    $recent = $recentQuery->fetchAll();
}

$title = $leader ? $views[$view][0] : ($canSetup ? 'Activer l’espace zones' : 'Connexion');
ri_admin_head($title);
?>
<?php if (!$leader): ?>
<header class="admin-login-bar">
  <a class="admin-home-link" href="./"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voir le site</a>
  <?php if ($localSetup): ?><span class="admin-db"><span></span> Base MySQL connectée</span><?php endif ?>
</header>
<main id="contenu" class="admin-sign-in">
  <div class="admin-login-brand">
    <img src="images/1blanc.png" width="666" height="275" alt="Royal Impact">
    <p>Espace des responsables<br> de zone</p>
  </div>
  <div class="admin-login-card">
    <header class="admin-view-heading">
      <h1><?= $e($title) ?></h1>
      <p><?= $canSetup ? 'Crée le compte qui pourra ajouter les responsables de zone.' : 'Connecte-toi pour publier les nouvelles de ta zone.' ?></p>
    </header>
    <?php ri_admin_alerts($error, $notice); ?>
    <form class="news-form admin-login-form" method="post" action="espace-zones">
      <input type="hidden" name="csrf" value="<?= $csrf ?>">
      <input type="hidden" name="action" value="<?= $canSetup ? 'setup' : 'login' ?>">
      <?php if ($canSetup && !$localSetup): ?>
      <label>Code d’installation <input name="setup_token" type="password" required maxlength="64" autocomplete="off"></label>
      <?php endif ?>
      <label>Identifiant
        <input name="username" autocomplete="username" required maxlength="40" autocapitalize="none">
      </label>
      <?php if ($canSetup): ?>
      <label>Nom de la zone <input name="zone" value="Royal Impact" required maxlength="80"></label>
      <?php endif ?>
      <label>Mot de passe
        <input name="password" type="password" autocomplete="<?= $canSetup ? 'new-password' : 'current-password' ?>" required <?= $canSetup ? 'minlength="12"' : '' ?> maxlength="72">
      </label>
      <button class="news-button"><?= $canSetup ? 'Créer le compte' : 'Se connecter' ?></button>
    </form>
  </div>
</main>
<?php else: ?>
<div class="admin-shell" data-admin-shell>
  <header class="admin-topbar">
    <div class="admin-topbar-inner">
      <button class="admin-menu-toggle" type="button" aria-controls="admin-sidebar" aria-expanded="false" data-admin-toggle hidden>
        <i class="bi bi-list" aria-hidden="true"></i> Menu
      </button>
      <div class="admin-topbar-zone"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= $e($leader['zone']) ?></div>
      <div class="admin-topbar-end">
        <?php if ($localSetup): ?><span class="admin-db"><span></span> Base MySQL connectée</span><?php endif ?>
        <div class="admin-profile">
          <span class="admin-avatar" aria-hidden="true"><i class="bi <?= $isAdmin ? 'bi-shield-check' : 'bi-person' ?>"></i></span>
          <div><strong><?= $e($leader['username']) ?></strong><small><?= $isAdmin ? 'Superadministrateur' : 'Responsable de zone' ?></small></div>
        </div>
      </div>
    </div>
  </header>
  <aside class="admin-sidebar" id="admin-sidebar">
    <a class="admin-brand" href="espace-zones">
      <img src="images/1blanc.png" width="666" height="275" alt="Royal Impact">
      <span>Espace zones</span>
    </a>
    <nav class="admin-nav" aria-label="Navigation de l’administration">
      <?php foreach ($views as $key => [$label, $icon]): ?>
      <a class="admin-nav-link" href="<?= $e(ri_admin_path($key)) ?>" <?= $view === $key ? 'aria-current="page"' : '' ?>>
        <i class="bi <?= $e($icon) ?>" aria-hidden="true"></i><span><?= $e($label) ?></span>
      </a>
      <?php endforeach ?>
    </nav>
    <div class="admin-sidebar-actions">
      <a class="admin-nav-link" href="./">
        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Voir le site
      </a>
      <form method="post" action="espace-zones">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">
        <input type="hidden" name="action" value="logout">
        <button class="admin-nav-link" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Se déconnecter</button>
      </form>
    </div>
  </aside>

  <main id="contenu" class="admin-workspace">
    <?php ri_admin_alerts($error, $notice); ?>
    <?php if ($published): ?>
    <section class="news-alert" aria-labelledby="publication-confirmee">
      <h2 id="publication-confirmee"><i class="bi bi-check-circle" aria-hidden="true"></i> Article publié</h2>
      <div class="news-share">
        <label for="share-link">Lien à partager</label>
        <div class="news-share-controls">
          <input id="share-link" type="url" value="<?= $e(ri_url(ri_article_path($published))) ?>" readonly>
          <button class="news-button" type="button" data-copy-link>Copier le lien</button>
        </div>
        <p data-copy-status role="status"></p>
      </div>
      <div class="admin-share-links">
        <a href="<?= $e(ri_article_path($published)) ?>">Ouvrir l’article publié</a>
        <?php if ($myZoneUrl): ?><a href="<?= $e($myZoneUrl) ?>#actualites">Voir les actualités de ma zone</a><?php endif ?>
      </div>
    </section>
    <?php endif ?>

    <?php if ($view === 'accueil'): ?>
    <section class="admin-banner">
      <div>
        <h1>Vue d’ensemble</h1>
        <p>Partage les événements et les nouvelles de ta zone sur le site de Royal Impact.</p>
        <a class="news-button" href="<?= ri_admin_path('nouvelle') ?>"><i class="bi bi-pencil-square" aria-hidden="true"></i> Nouvelle publication</a>
      </div>
      <img src="images/1blanc.png" width="666" height="275" alt="">
    </section>
    <div class="admin-overview">
      <section class="admin-card">
        <div class="admin-card-heading">
          <h2>Dernières publications</h2>
          <?php if ($recent): ?><a href="<?= ri_admin_path('publications') ?>">Voir mes publications <i class="bi bi-arrow-right" aria-hidden="true"></i></a><?php endif ?>
        </div>
        <?php ri_admin_posts($recent); ?>
      </section>
      <section class="admin-card">
        <div class="admin-card-heading"><h2>Accès rapides</h2></div>
        <div class="admin-shortcuts">
          <?php if ($myZoneUrl): ?>
          <a href="<?= ri_admin_path('zone') ?>"><i class="bi bi-geo-alt" aria-hidden="true"></i><span>Modifier ma fiche de zone</span></a>
          <?php endif ?>
          <?php if ($isAdmin): ?>
          <a href="<?= ri_admin_path('responsables') ?>"><i class="bi bi-people" aria-hidden="true"></i><span>Ajouter un responsable</span></a>
          <?php endif ?>
          <a href="actualites"><i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span>Actualités du site</span></a>
        </div>
      </section>
    </div>
    <?php elseif ($view === 'publications'): ?>
    <header class="admin-view-heading admin-heading-with-action">
      <div><h1>Mes publications</h1><p>Retrouve tes publications et leurs liens publics.</p></div>
      <a class="news-button" href="<?= ri_admin_path('nouvelle') ?>"><i class="bi bi-pencil-square" aria-hidden="true"></i> Nouvelle publication</a>
    </header>
    <div class="admin-card">
      <?php ri_admin_posts($recent); ?>
      <?php ri_pagination($publicationPage, $publicationLastPage, static fn (int $number): string => ri_admin_path('publications') . '&page=' . $number, 'Pagination de mes publications'); ?>
    </div>
    <?php elseif ($view === 'nouvelle'): ?>
    <header class="admin-view-heading">
      <h1>Nouvelle publication</h1>
      <p>L’article apparaîtra dans les actualités avec le nom de ta zone.</p>
    </header>
    <form class="news-form" method="post" action="espace-zones?vue=nouvelle" enctype="multipart/form-data" data-publisher>
      <input type="hidden" name="csrf" value="<?= $csrf ?>">
      <input type="hidden" name="action" value="publish">
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= RI_PHOTO_LIMIT ?>">
      <label>Type de publication
        <select name="category" data-category required>
          <option value="news">Actualité</option>
          <option value="event" <?= $isEvent ? 'selected' : '' ?>>Événement</option>
        </select>
      </label>
      <label>Titre <input name="title" maxlength="120" required value="<?= $oldPost('title') ?>"></label>
      <label>Résumé <input name="summary" maxlength="240" required value="<?= $oldPost('summary') ?>"></label>
      <label>Texte de l’article <textarea name="body" rows="8" maxlength="10000" required><?= $oldPost('body') ?></textarea></label>
      <fieldset data-event-fields>
        <legend>Détails de l’événement</legend>
        <label>Date <input name="event_date" type="date" value="<?= $oldPost('event_date') ?>"></label>
        <div class="news-time-pair">
          <label>Heure de début (facultatif) <input name="start_time" type="time" value="<?= $oldPost('start_time') ?>"></label>
          <label>Heure de fin (facultatif) <input name="end_time" type="time" value="<?= $oldPost('end_time') ?>"></label>
        </div>
        <label>Lieu (facultatif) <input name="location" maxlength="160" value="<?= $oldPost('location') ?>"></label>
      </fieldset>
      <label>Photos
        <input name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" required multiple aria-describedby="photo-hint" data-photos>
        <small id="photo-hint">Ajoute 1 à 3 photos (JPG, PNG ou WebP, 2 Mo par photo). La première sert de couverture.</small>
      </label>
      <div class="news-photo-preview" data-photo-preview aria-live="polite"></div>
      <button class="news-button"><i class="bi bi-arrow-up-right" aria-hidden="true"></i> Publier sur le site</button>
    </form>

    <?php elseif ($view === 'zone'): ?>
    <header class="admin-view-heading admin-heading-with-action">
      <div><h1>Fiche de zone</h1><p>Mets à jour la présentation et la photo de couverture de ta zone.</p></div>
      <a class="news-button news-button-secondary" href="<?= $e($myZoneUrl) ?>">
        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> Voir la fiche publique
      </a>
    </header>
    <form class="news-form" method="post" action="espace-zones?vue=zone" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?= $csrf ?>">
      <input type="hidden" name="action" value="update-zone">
      <input type="hidden" name="MAX_FILE_SIZE" value="<?= RI_PHOTO_LIMIT ?>">
      <label>Présentation
        <textarea name="description" rows="5" maxlength="2000"><?= $e($action === 'update-zone' ? ri_field('description') : $myZone['description']) ?></textarea>
      </label>
      <label>Photo de couverture (facultatif)
        <input name="cover[]" type="file" accept="image/jpeg,image/png,image/webp">
        <small>JPG, PNG ou WebP, 2 Mo maximum.</small>
      </label>
      <button class="news-button">Enregistrer la présentation</button>
    </form>
    <?php elseif ($view === 'responsables'): ?>
      <?php require __DIR__ . '/includes/admin-accounts-view.php'; ?>
    <?php elseif ($view === 'invitations'): ?>
      <?php require __DIR__ . '/includes/admin-invitations-view.php'; ?>
    <?php endif ?>
  </main>
</div>
<?php endif ?>
</body>
</html>
