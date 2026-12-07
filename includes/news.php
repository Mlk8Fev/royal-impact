<?php
declare(strict_types=1);

const RI_ROOT = __DIR__ . '/..';
const RI_SEED_SLUG = 'radah-2026-lumiere-des-nations';
const RI_COLLECTION_SLUG = 'la-grande-collecte';

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/zones.php';
require_once __DIR__ . '/pagination.php';
require_once __DIR__ . '/invitations.php';

const RI_PHOTO_LIMIT = 2 * 1024 * 1024;

date_default_timezone_set('Africa/Abidjan');

function ri_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function ri_url(string $path): string
{
    $origin = rtrim(getenv('RI_PUBLIC_URL') ?: (string) (ri_config()['public_url'] ?? ''), '/');
    if ($origin === '') {
        $host = $_SERVER['HTTP_HOST'] ?? '127.0.0.1';
        if (!preg_match('/\A(?:[a-z0-9.-]+|\[[a-f0-9:]+\])(?::[0-9]{1,5})?\z/i', $host)) {
            $host = '127.0.0.1';
        }
        $scheme = ri_is_https() ? 'https' : 'http';
        $mount = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/');
        $origin = $scheme . '://' . $host . $mount;
    }

    return $origin . '/' . $path;
}

function ri_article_path(string $slug): string
{
    return 'article.php?slug=' . rawurlencode($slug);
}

function ri_photo_path(array $post, int $position = 1): string
{
    return match ($post['slug']) {
        RI_SEED_SLUG => 'images/actualites/radah-2026.jpg',
        RI_COLLECTION_SLUG => 'images/actualites/la-grande-collecte.jpg',
        default => 'photo.php?article=' . (int) $post['id'] . '&photo=' . $position,
    };
}

function ri_find_post(PDO $db, string $slug): ?array
{
    $query = $db->prepare('SELECT * FROM posts WHERE slug = ?');
    $query->execute([$slug]);
    return $query->fetch() ?: null;
}

function ri_date(string $value): string
{
    $date = new DateTimeImmutable($value);
    $date = $date->setTimezone(new DateTimeZone('Africa/Abidjan'));
    $months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    return $date->format('j') . ' ' . $months[(int) $date->format('n') - 1] . ' ' . $date->format('Y');
}

function ri_time_label(array $post): string
{
    return substr($post['start_time'], 0, 5) . ($post['end_time'] ? ' – ' . substr($post['end_time'], 0, 5) : '');
}

function ri_session(): void
{
    session_name('royal_impact_leaders');
    session_start([
        'use_strict_mode' => true,
        'use_only_cookies' => true,
        'cookie_httponly' => true,
        'cookie_secure' => ri_is_https(),
        'cookie_samesite' => 'Lax',
    ]);
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
}

function ri_csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function ri_check_csrf(): void
{
    $candidate = $_POST['csrf'] ?? null;
    if (!is_string($candidate) || !hash_equals(ri_csrf(), $candidate)) {
        http_response_code(403);
        throw new DomainException('La session du formulaire a expiré. Recharge la page et réessaie.');
    }
}

function ri_has_admin(PDO $db): bool
{
    return (bool) $db->query("SELECT 1 FROM leaders WHERE role = 'admin' LIMIT 1")->fetchColumn();
}

function ri_account_identity(string $username, string $zone): array
{
    $username = strtolower(trim($username));
    $zone = trim($zone);
    if (!preg_match('/\A[a-z0-9][a-z0-9._-]{2,39}\z/', $username)) {
        throw new DomainException('L’identifiant doit contenir 3 à 40 caractères : lettres sans accents, chiffres, point, tiret ou soulignement.');
    }
    if ($zone === '' || mb_strlen($zone) > 80) {
        throw new DomainException('Indique un nom de zone de 80 caractères maximum.');
    }
    return [$username, $zone];
}

function ri_account_password_hash(string $password): string
{
    if (strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")) {
        throw new DomainException('Choisis un mot de passe de 12 à 72 octets.');
    }

    return password_hash($password, PASSWORD_DEFAULT);
}

function ri_create_account(PDO $db, string $username, string $zone, string $password, string $role = 'leader'): void
{
    [$username, $zone] = ri_account_identity($username, $zone);
    $hash = ri_account_password_hash($password);
    $sql = 'INSERT INTO leaders (username, zone, password_hash, role, zone_slug) VALUES (?, ?, ?, ?, ?)';

    $db->beginTransaction();
    try {
        $zoneSlug = ri_register_zone($db, $zone);
        $insert = $db->prepare($sql);
        $insert->execute([$username, $zone, $hash, $role, $zoneSlug]);
        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062) {
            $message = $role === 'admin' && ri_has_admin($db)
                ? 'Un compte administrateur existe déjà.'
                : 'Cet identifiant est déjà utilisé.';
            throw new DomainException($message);
        }
        throw $error;
    }
}

function ri_login(PDO $db, string $username, string $password): ?array
{
    $address = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
    $now = time();
    $db->beginTransaction();
    try {
        $claim = $db->prepare('INSERT INTO login_attempts (address, attempts, resets_at) VALUES (?, 0, ?) ON DUPLICATE KEY UPDATE address = address');
        $claim->execute([$address, $now + 15 * 60]);
        $locked = $db->prepare('SELECT attempts, resets_at FROM login_attempts WHERE address = ? FOR UPDATE');
        $locked->execute([$address]);
        $window = $locked->fetch();
        $expired = (int) $window['resets_at'] <= $now;
        $attempts = $expired ? 0 : (int) $window['attempts'];
        if ($attempts >= 10) {
            throw new DomainException('Trop de tentatives. Réessaie dans quelques minutes.');
        }
        $record = $db->prepare('UPDATE login_attempts SET attempts = ?, resets_at = ? WHERE address = ?');
        $record->execute([$attempts + 1, $expired ? $now + 15 * 60 : $window['resets_at'], $address]);
        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }

    $query = $db->prepare('SELECT * FROM leaders WHERE username = ?');
    $query->execute([strtolower(trim($username))]);
    $leader = $query->fetch();
    $dummy = '$2y$12$93pm1SW5PPiYnPZqmpd5GuFVB23.O481XaCqCDP3zIV0RzU5jDcpm';
    $valid = strlen($password) <= 72 && password_verify($password, $leader['password_hash'] ?? $dummy);
    if (!$leader || !$valid) {
        return null;
    }

    $clear = $db->prepare('DELETE FROM login_attempts WHERE address = ?');
    $clear->execute([$address]);
    return $leader;
}

function ri_field(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) && mb_check_encoding($value, 'UTF-8') ? trim($value) : '';
}

function ri_uploaded_photos(array $upload, int $maximum = 3): array
{
    $message = $maximum === 1 ? 'Ajoute une seule photo de couverture.' : 'Ajoute une à trois photos.';
    $errors = $upload['error'] ?? [];
    if (!is_array($errors)) {
        throw new DomainException($message);
    }
    $indices = array_keys(array_filter($errors, static fn ($error) => $error !== UPLOAD_ERR_NO_FILE));
    if (count($indices) < 1 || count($indices) > $maximum) {
        throw new DomainException($message);
    }

    $images = [];
    foreach ($indices as $index) {
        $file = $upload['tmp_name'][$index] ?? '';
        if ($errors[$index] !== UPLOAD_ERR_OK || ($upload['size'][$index] ?? 0) > RI_PHOTO_LIMIT || !is_string($file) || !is_uploaded_file($file)) {
            throw new DomainException('Chaque photo doit peser 2 Mo maximum.');
        }
        $size = @getimagesize($file);
        if (!$size || $size[0] * $size[1] > 20_000_000 || !in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            throw new DomainException('Choisis des photos JPG, PNG ou WebP de 20 mégapixels maximum.');
        }
        $source = @imagecreatefromstring((string) file_get_contents($file));
        if (!$source) {
            throw new DomainException('Une des photos est illisible.');
        }

        // Safari and other browsers honor EXIF in the original JPEG. Apply its
        // orientation before exporting the resized image without metadata.
        if ($size[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($file) ?: [];
            $orientation = (int) ($exif['Orientation'] ?? 1);
            if (in_array($orientation, [2, 4, 5, 7], true)) {
                imageflip($source, $orientation === 4 ? IMG_FLIP_VERTICAL : IMG_FLIP_HORIZONTAL);
            }
            $angle = match ($orientation) { 3 => 180, 5, 8 => 90, 6, 7 => -90, default => 0 };
            if ($angle !== 0) {
                $source = imagerotate($source, $angle, 0) ?: $source;
            }
        }

        $factor = min(1, 1800 / max(imagesx($source), imagesy($source)));
        $photo = $factor < 1
            ? imagescale($source, max(1, (int) (imagesx($source) * $factor)), max(1, (int) (imagesy($source) * $factor)))
            : $source;
        if (!$photo) {
            throw new DomainException('Impossible de redimensionner cette photo.');
        }
        imagepalettetotruecolor($photo);
        imagealphablending($photo, false);
        imagesavealpha($photo, true);
        ob_start();
        try {
            $written = imagewebp($photo, null, 85);
            $bytes = (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }
        if (!$written || $bytes === '') {
            throw new DomainException('Impossible d’enregistrer cette photo.');
        }
        $images[] = $bytes;
    }

    return $images;
}

function ri_publish(PDO $db, array $leader): string
{
    $category = ri_field('category');
    $title = ri_field('title');
    $summary = ri_field('summary');
    $body = ri_field('body');
    if (!in_array($category, ['event', 'news'], true)
        || $title === '' || mb_strlen($title) > 120
        || $summary === '' || mb_strlen($summary) > 240
        || $body === '' || mb_strlen($body) > 10000) {
        throw new DomainException('Vérifie le type, le titre, le résumé et le texte de l’article.');
    }

    $date = $start = $end = null;
    $location = '';
    if ($category === 'event') {
        $date = ri_field('event_date');
        $start = ri_field('start_time') ?: null;
        $end = ri_field('end_time') ?: null;
        $location = ri_field('location');
        $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if (!$parsedDate || $parsedDate->format('Y-m-d') !== $date || mb_strlen($location) > 160) {
            throw new DomainException('Indique une date valide et un lieu de 160 caractères maximum.');
        }
        foreach ([$start, $end] as $time) {
            if ($time !== null && !preg_match('/\A(?:[01][0-9]|2[0-3]):[0-5][0-9]\z/', $time)) {
                throw new DomainException('Utilise un horaire au format HH:MM.');
            }
        }
        if ($end !== null && ($start === null || $end <= $start)) {
            throw new DomainException('L’heure de fin doit être après l’heure de début.');
        }
    }

    $photos = ri_uploaded_photos($_FILES['photos'] ?? []);
    $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $title) ?: '';
    $base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($ascii)), '-');
    $slug = rtrim(substr($base, 0, 75), '-') ?: 'publication';
    $slug .= '-' . bin2hex(random_bytes(8));

    $db->beginTransaction();
    try {
        $insert = $db->prepare(
            'INSERT INTO posts (slug, category, title, summary, body, zone, event_date, start_time, end_time, location, published_at, leader_id, zone_slug)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $insert->execute([$slug, $category, $title, $summary, $body, $leader['zone'], $date, $start, $end, $location, gmdate('c'), $leader['id'], $leader['zone_slug']]);
        $postId = (int) $db->lastInsertId();
        $addPhoto = $db->prepare('INSERT INTO photos (post_id, position, image) VALUES (?, ?, ?)');
        foreach ($photos as $index => $image) {
            $addPhoto->bindValue(1, $postId, PDO::PARAM_INT);
            $addPhoto->bindValue(2, $index + 1, PDO::PARAM_INT);
            $addPhoto->bindValue(3, $image, PDO::PARAM_LOB);
            $addPhoto->execute();
        }
        $db->commit();
    } catch (Throwable $error) {
        $db->rollBack();
        throw $error;
    }

    return $slug;
}
