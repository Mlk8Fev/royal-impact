<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';

$db = ri_db();
if (isset($_GET['zone'])) {
    $zone = $_GET['zone'];
    if (!is_string($zone) || strlen($zone) > 160) {
        http_response_code(404);
        exit;
    }
    $query = $db->prepare('SELECT cover FROM zones WHERE slug = ? AND listed = 1 AND cover IS NOT NULL');
    $query->execute([$zone]);
} else {
    $article = filter_input(INPUT_GET, 'article', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $position = filter_input(INPUT_GET, 'photo', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 3]]);
    if (!$article || !$position) {
        http_response_code(404);
        exit;
    }
    $query = $db->prepare('SELECT image FROM photos WHERE post_id = ? AND position = ?');
    $query->execute([$article, $position]);
}
$image = $query->fetchColumn();
if ($image === false) {
    http_response_code(404);
    exit;
}

header('Content-Type: image/webp');
header('X-Content-Type-Options: nosniff');
header(isset($_GET['zone']) ? 'Cache-Control: no-cache' : 'Cache-Control: public, max-age=86400');
header('Content-Length: ' . strlen($image));
echo $image;
