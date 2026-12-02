<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = explode('?', $uri, 2)[0];
if (preg_match('~^/(index|ADN|biblio|fairedon|semerRI)\.html$~D', $path, $match)) {
    $query = $_SERVER['QUERY_STRING'] ?? '';
    $suffix = $query !== '' ? '?' . $query : '';
    header('Location: /' . $match[1] . '.php' . $suffix, true, 301);
    exit;
}

return false;
