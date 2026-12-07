<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$path = explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
$routes = ['ADN', 'biblio', 'fairedon', 'semerRI', 'actualites', 'article', 'espace-zones',
           'notre-leader', 'photo', 'zone', 'zones', 'inscription-radah'];
$legacyHtml = ['index', 'ADN', 'biblio', 'fairedon', 'semerRI'];

if (preg_match('~^/([a-zA-Z-]+)\.(php|html)$~D', $path, $match)
    && in_array($match[1], $match[2] === 'html' ? $legacyHtml : [...$routes, 'index'], true)) {
    $target = $match[1] === 'index' ? '/' : '/' . $match[1];
    $query = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . $target . ($query !== '' ? '?' . $query : ''), true, 308);
    exit;
}

$route = substr($path, 1);
if (in_array($route, $routes, true) && is_file(__DIR__ . '/' . $route . '.php')) {
    require __DIR__ . '/' . $route . '.php';
    return true;
}
return false;
