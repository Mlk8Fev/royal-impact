<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/includes/news.php';

if ($argc < 3) {
    fwrite(STDERR, "Usage : php scripts/initialiser-admin.php IDENTIFIANT 'Nom de zone' (mot de passe sur stdin)\n");
    exit(1);
}

$password = rtrim((string) fgets(STDIN), "\r\n");
try {
    ri_create_account(ri_db(), $argv[1], $argv[2], $password, 'admin');
    fwrite(STDOUT, "Compte administrateur initial créé.\n");
} catch (DomainException $error) {
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}
