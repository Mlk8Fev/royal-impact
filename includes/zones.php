<?php
declare(strict_types=1);

function ri_zone_key(string $name): string
{
    $fold = [
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ä' => 'a', 'ã' => 'a', 'å' => 'a', 'æ' => 'ae',
        'ç' => 'c', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i', 'ñ' => 'n',
        'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o', 'ø' => 'o', 'œ' => 'oe',
        'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'ÿ' => 'y',
    ];
    $name = strtr(mb_strtolower(trim($name), 'UTF-8'), $fold);
    $name = preg_replace('/\p{M}+/u', '', $name) ?? $name;
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', $name), '-');

    if (strlen($slug) > 120 || preg_match('/(?![a-z])\p{L}/u', $name)) {
        $slug = rtrim(substr($slug ?: 'zone', 0, 100), '-') . '-' . substr(hash('sha256', $name), 0, 16);
    }

    return match ($slug) {
        'yop', 'ri-yop' => 'yopougon',
        'yakro', 'ri-yakro' => 'yamoussoukro',
        'ri-france', 'royal-impact-france' => 'france',
        'lome-et-ouaga', 'lome-ouagadougou' => 'lome-ouaga',
        'amerique-du-nord', 'ri-north-america' => 'north-america',
        default => $slug,
    };
}

function ri_zone_path(string $slug): string
{
    return 'zone.php?slug=' . rawurlencode($slug);
}

function ri_zone_find(PDO $db, string $slug): ?array
{
    $query = $db->prepare('SELECT slug, name, country, image, listed, description, cover IS NOT NULL AS has_cover FROM zones WHERE slug = ?');
    $query->execute([$slug]);
    return $query->fetch() ?: null;
}

function ri_register_zone(PDO $db, string $name, string $country = 'Autres zones', string $image = 'Monde.jpg', bool $listed = true): string
{
    $slug = ri_zone_key($name);
    if ($slug === '') {
        $slug = 'zone-' . substr(hash('sha256', $name), 0, 16);
    }
    $insert = $db->prepare('INSERT INTO zones (slug, name, country, image, listed, description) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE slug = slug');
    $insert->execute([$slug, $name, $country, $image, $listed ? 1 : 0, '']);

    return $slug;
}

function ri_zone_cover(array $zone): string
{
    return $zone['has_cover']
        ? 'photo.php?zone=' . rawurlencode($zone['slug'])
        : 'images/' . rawurlencode($zone['image']);
}

function ri_update_zone(PDO $db, array $leader): void
{
    $slug = $leader['zone_slug'];
    $zone = $slug ? ri_zone_find($db, $slug) : null;
    if (!$zone || !$zone['listed']) {
        http_response_code(403);
        throw new DomainException('Ce compte n’est pas associé à une fiche de zone.');
    }

    $description = ri_field('description');
    if (mb_strlen($description) > 2000) {
        throw new DomainException('La présentation doit contenir 2 000 caractères maximum.');
    }
    $upload = $_FILES['cover'] ?? [];
    $hasPhoto = ($upload['error'][0] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    if (!$hasPhoto) {
        $query = $db->prepare('UPDATE zones SET description = ? WHERE slug = ?');
        $query->execute([$description, $slug]);
        return;
    }

    [$cover] = ri_uploaded_photos($upload, 1);
    $query = $db->prepare('UPDATE zones SET description = ?, cover = ? WHERE slug = ?');
    $query->bindValue(1, $description);
    $query->bindValue(2, $cover, PDO::PARAM_LOB);
    $query->bindValue(3, $slug);
    $query->execute();
}
