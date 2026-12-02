<?php
declare(strict_types=1);

function ri_config(): array
{
    static $config;
    if (is_array($config)) {
        return $config;
    }

    $path = getenv('RI_CONFIG_FILE') ?: dirname(__DIR__, 2) . '/royal-impact-data/mysql.php';
    $path = realpath($path);
    $root = realpath(($_SERVER['DOCUMENT_ROOT'] ?? '') ?: RI_ROOT);
    if (!$path || !$root || !is_file($path) || !is_readable($path)
        || str_starts_with($path, rtrim($root, '/') . '/')) {
        throw new RuntimeException('Le fichier de configuration MySQL doit être lisible et hors de la racine web.');
    }

    $candidate = require $path;
    if (!is_array($candidate) || !is_array($candidate['db'] ?? null)) {
        throw new RuntimeException('La configuration MySQL doit contenir la clé db.');
    }

    return $config = $candidate;
}

function ri_mysql(): PDO
{
    static $db;

    return $db ??= ri_connect_mysql(ri_config()['db']);
}

function ri_db(): PDO
{
    try {
        return ri_mysql();
    } catch (Throwable $error) {
        if (PHP_SAPI === 'cli') {
            throw $error;
        }
        error_log('Royal Impact : connexion MySQL indisponible [' . $error->getCode() . ']');
        http_response_code(503);
        header('Content-Type: text/plain; charset=UTF-8');
        exit('Le service Actualités est temporairement indisponible.');
    }
}

function ri_connect_mysql(array $settings): PDO
{
    $database = $settings['database'] ?? '';
    $username = $settings['username'] ?? '';
    $password = $settings['password'] ?? '';
    if (!is_string($database) || !preg_match('/\A[a-zA-Z0-9_]+\z/', $database)
        || !is_string($username) || $username === '' || !is_string($password) || $password === '') {
        throw new RuntimeException('Renseigne le nom de la base, l’utilisateur et le mot de passe MySQL.');
    }

    $socket = $settings['socket'] ?? null;
    if ($socket !== null) {
        if (!is_string($socket) || !preg_match('/\A\/[^;\r\n\x00]+\z/', $socket)) {
            throw new RuntimeException('Le socket MySQL doit être un chemin absolu.');
        }
        $endpoint = 'unix_socket=' . $socket;
    } else {
        $host = $settings['host'] ?? 'localhost';
        $port = $settings['port'] ?? 3306;
        if (!is_string($host) || !preg_match('/\A[a-zA-Z0-9.:\[\]_-]+\z/', $host)
            || !is_int($port) || $port < 1 || $port > 65535) {
            throw new RuntimeException('Renseigne un hôte et un port MySQL valides.');
        }
        $endpoint = "host=$host;port=$port";
    }

    return new PDO(
        "mysql:$endpoint;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}

function ri_is_https(): bool
{
    return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
}
