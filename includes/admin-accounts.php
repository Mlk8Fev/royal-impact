<?php
declare(strict_types=1);

function ri_admin_account_path(string $mode = 'liste', int $id = 0): string
{
    $path = ri_admin_path('responsables');
    if ($mode !== 'liste') {
        $path .= '&mode=' . rawurlencode($mode);
    }
    if ($id > 0) {
        $path .= '&compte=' . $id;
    }
    return $path;
}

function ri_find_responsable(PDO $db, int $id, bool $lock = false): ?array
{
    $query = $db->prepare("SELECT id, username, zone, zone_slug FROM leaders WHERE id = ? AND role = 'leader'" . ($lock ? ' FOR UPDATE' : ''));
    $query->execute([$id]);
    return $query->fetch() ?: null;
}

function ri_edit_responsable(PDO $db, int $id, string $username, string $zone, string $password): void
{
    [$username, $zone] = ri_account_identity($username, $zone);
    $hash = $password !== '' ? ri_account_password_hash($password) : null;

    $db->beginTransaction();
    try {
        if (!ri_find_responsable($db, $id, true)) {
            throw new DomainException('Ce compte de responsable est introuvable.');
        }
        $slug = ri_register_zone($db, $zone);
        $query = $db->prepare("UPDATE leaders SET username = ?, zone = ?, zone_slug = ?, password_hash = COALESCE(?, password_hash) WHERE id = ? AND role = 'leader'");
        $query->execute([$username, $zone, $slug, $hash, $id]);
        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062) {
            throw new DomainException('Cet identifiant est déjà utilisé.');
        }
        throw $error;
    }
}

function ri_delete_responsable(PDO $db, int $id): void
{
    $db->beginTransaction();
    try {
        if (!ri_find_responsable($db, $id, true)) {
            throw new DomainException('Ce compte de responsable est introuvable.');
        }
        // Conserver les articles, leurs photos et leur zone après la suppression du compte.
        $unlink = $db->prepare('UPDATE posts SET leader_id = NULL WHERE leader_id = ?');
        $unlink->execute([$id]);
        $delete = $db->prepare("DELETE FROM leaders WHERE id = ? AND role = 'leader'");
        $delete->execute([$id]);
        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }
}
