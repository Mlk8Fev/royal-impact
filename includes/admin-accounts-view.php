<?php
declare(strict_types=1);

$mode = $_GET['mode'] ?? 'liste';
$mode = in_array($mode, ['ajouter', 'voir', 'modifier', 'supprimer'], true) ? $mode : 'liste';
$person = in_array($mode, ['voir', 'modifier', 'supprimer'], true) ? ri_find_responsable($db, $accountId) : null;
$listUrl = ri_admin_account_path();
?>
<header class="admin-view-heading admin-heading-with-action">
  <div>
    <h1>Responsables</h1>
    <?php if ($mode === 'liste'): ?><p>Gère les accès de publication des responsables de zone.</p><?php endif ?>
  </div>
  <?php if ($mode === 'liste'): ?>
  <a class="news-button" href="<?= $e(ri_admin_account_path('ajouter')) ?>">Ajouter un responsable</a>
  <?php else: ?>
  <a class="news-button news-button-secondary" href="<?= $e($listUrl) ?>">Voir la liste</a>
  <?php endif ?>
</header>
<?php if ($mode === 'liste'): ?>
  <?php
    $pageSize = 25;
    $total = (int) $db->query("SELECT COUNT(*) FROM leaders WHERE role = 'leader'")->fetchColumn();
    $accountLastPage = max(1, (int) ceil($total / $pageSize));
    $accountPage = ri_page_number($accountLastPage);
    $query = $db->prepare("SELECT id, username, zone FROM leaders WHERE role = 'leader' ORDER BY zone, username, id LIMIT ? OFFSET ?");
    $query->bindValue(1, $pageSize, PDO::PARAM_INT);
    $query->bindValue(2, ($accountPage - 1) * $pageSize, PDO::PARAM_INT);
    $query->execute();
    $accounts = $query->fetchAll();
  ?>
  <section class="admin-card" aria-label="Liste des responsables">
    <?php if (!$accounts): ?><p>Aucun compte de responsable pour le moment.</p><?php endif ?>
    <ul class="admin-account-list">
      <?php foreach ($accounts as $row): ?>
      <li>
        <div><strong><?= $e($row['username']) ?></strong><p><?= $e($row['zone']) ?></p></div>
        <div class="admin-account-actions">
          <?php foreach (['voir' => 'Voir', 'modifier' => 'Modifier', 'supprimer' => 'Supprimer'] as $key => $actionLabel): ?>
          <a href="<?= $e(ri_admin_account_path($key, (int) $row['id'])) ?>" aria-label="<?= $e($actionLabel . ' le compte ' . $row['username']) ?>"><?= $e($actionLabel) ?></a>
          <?php endforeach ?>
        </div>
      </li>
      <?php endforeach ?>
    </ul>
    <?php ri_pagination($accountPage, $accountLastPage, static fn (int $number): string => $listUrl . '&page=' . $number, 'Pagination des responsables'); ?>
  </section>
<?php elseif ($mode === 'ajouter' || ($mode === 'modifier' && $person)): ?>
  <?php
    $editing = $mode === 'modifier';
    $saving = $action === ($editing ? 'edit-leader' : 'create-leader');
    $zoneNames = $db->query('SELECT name FROM zones WHERE listed = 1 ORDER BY name')->fetchAll(PDO::FETCH_COLUMN);
  ?>
  <form class="news-form" method="post" action="<?= $e(ri_admin_account_path($mode, $editing ? $accountId : 0)) ?>">
    <h2><?= $editing ? 'Modifier le compte' : 'Ajouter un responsable' ?></h2>
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <input type="hidden" name="action" value="<?= $editing ? 'edit-leader' : 'create-leader' ?>">
    <label>Identifiant
      <input name="username" value="<?= $e($saving ? ri_field('username') : ($person['username'] ?? '')) ?>" autocomplete="off" autocapitalize="none" required maxlength="40">
    </label>
    <label>Zone
      <input name="zone" value="<?= $e($saving ? ri_field('zone') : ($person['zone'] ?? '')) ?>" list="zones-existantes" required maxlength="80">
    </label>
    <datalist id="zones-existantes">
      <?php foreach ($zoneNames as $name): ?><option value="<?= $e($name) ?>"></option><?php endforeach ?>
    </datalist>
    <label><?= $editing ? 'Nouveau mot de passe (facultatif)' : 'Mot de passe' ?>
      <input name="password" type="password" autocomplete="new-password" <?= $editing ? '' : 'required' ?> minlength="12" maxlength="72">
      <?php if ($editing): ?><small>Laisse ce champ vide pour conserver le mot de passe actuel.</small><?php endif ?>
    </label>
    <button class="news-button"><?= $editing ? 'Enregistrer les modifications' : 'Créer le compte de zone' ?></button>
  </form>
<?php elseif ($person && $mode === 'voir'): ?>
  <section class="admin-card admin-account-detail">
    <h2><?= $e($person['username']) ?></h2>
    <p>Responsable de zone · <?= $e($person['zone']) ?></p>
    <div class="admin-account-actions">
      <a href="<?= $e(ri_admin_account_path('modifier', $accountId)) ?>">Modifier</a>
      <a href="<?= $e(ri_admin_account_path('supprimer', $accountId)) ?>">Supprimer</a>
    </div>
  </section>
<?php elseif ($person && $mode === 'supprimer'): ?>
  <form class="news-form" method="post" action="<?= $e(ri_admin_account_path('supprimer', $accountId)) ?>">
    <h2>Supprimer le compte <?= $e($person['username']) ?> ?</h2>
    <p>Le responsable perdra son accès au panneau. Ses publications resteront visibles sur le site.</p>
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <input type="hidden" name="action" value="delete-leader">
    <div class="admin-account-actions">
      <a href="<?= $e($listUrl) ?>">Annuler</a>
      <button class="news-button admin-danger" type="submit">Confirmer la suppression</button>
    </div>
  </form>
<?php else: ?>
  <p class="news-alert news-alert-error">Ce compte de responsable est introuvable.</p>
<?php endif ?>
