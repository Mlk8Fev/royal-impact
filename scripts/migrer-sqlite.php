<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/includes/news.php';

try {
    $sourcePath = realpath($argv[1] ?? '');
    if (!$sourcePath || !is_file($sourcePath)) {
        throw new RuntimeException('Usage : php scripts/migrer-sqlite.php /chemin/actualites.sqlite');
    }

    $source = new PDO('sqlite:' . $sourcePath, options: [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $source->exec('PRAGMA query_only = ON');
    if ((int) $source->query('PRAGMA user_version')->fetchColumn() !== 2) {
        throw new RuntimeException('La source doit être la base SQLite version 2 de Royal Impact.');
    }

    $source->beginTransaction();
    $target = ri_db();
    $target->beginTransaction();
    $posts = $target->query('SELECT id, slug FROM posts ORDER BY id FOR UPDATE')->fetchAll(PDO::FETCH_KEY_PAIR);
    $seedSlugs = [RI_SEED_SLUG, RI_COLLECTION_SLUG];
    if (array_diff($posts, $seedSlugs)
        || (int) $target->query('SELECT COUNT(*) FROM leaders')->fetchColumn() !== 0
        || (int) $target->query('SELECT COUNT(*) FROM photos')->fetchColumn() !== 0
        || (int) $target->query("SELECT COUNT(*) FROM zones WHERE cover IS NOT NULL OR description <> ''")->fetchColumn() !== 0) {
        throw new RuntimeException('La destination doit contenir uniquement le schéma et les annonces initiales.');
    }

    $tables = [
        'zones' => ['slug', 'name', 'country', 'image', 'listed', 'description', 'cover'],
        'leaders' => ['id', 'username', 'zone', 'password_hash', 'role', 'zone_slug'],
        'posts' => ['id', 'slug', 'category', 'title', 'summary', 'body', 'zone', 'event_date', 'start_time', 'end_time', 'location', 'published_at', 'leader_id', 'zone_slug'],
        'photos' => ['post_id', 'position', 'image'],
    ];
    $counters = [];
    foreach ($tables as $table => $columns) {
        $columnList = implode(', ', $columns);
        $params = implode(', ', array_fill(0, count($columns), '?'));
        $insert = $target->prepare("INSERT INTO $table ($columnList) VALUES ($params)");
        $select = $source->query("SELECT $columnList FROM $table");
        $counters[$table] = 0;
        while ($row = $select->fetch()) {
            if ($table === 'zones') {
                // The source contains the current display names and covers.
                importZone($target, $row);
            } elseif ($table === 'posts' && in_array($row['slug'], $posts, true)) {
                if (($posts[$row['id']] ?? null) !== $row['slug']) {
                    throw new RuntimeException('Les identifiants des annonces initiales diffèrent entre les deux bases.');
                }
                $values = array_slice($row, 2);
                $assignments = implode(', ', array_map(static fn (string $column): string => "$column = ?", array_keys($values)));
                $update = $target->prepare("UPDATE posts SET $assignments WHERE id = ? AND slug = ?");
                $update->execute([...array_values($values), $row['id'], $row['slug']]);
            } else {
                if ($table === 'photos') {
                    $insert->bindValue(1, (int) $row['post_id'], PDO::PARAM_INT);
                    $insert->bindValue(2, (int) $row['position'], PDO::PARAM_INT);
                    $insert->bindValue(3, $row['image'], PDO::PARAM_LOB);
                    $insert->execute();
                } else {
                    $insert->execute(array_values($row));
                }
            }
            $counters[$table]++;
        }
    }
    $target->commit();
    $source->commit();
    printf(
        "Migration terminée : %d zones, %d comptes, %d articles et %d photos.\n",
        $counters['zones'],
        $counters['leaders'],
        $counters['posts'],
        $counters['photos']
    );
} catch (Throwable $error) {
    if (isset($target) && $target->inTransaction()) {
        $target->rollBack();
    }
    if ($error instanceof PDOException) {
        fprintf(STDERR, "Migration interrompue (SQLSTATE %s). Aucune donnée n’a été importée.\n", $error->getCode());
    } else {
        fprintf(STDERR, "%s\n", $error->getMessage());
    }
    exit(1);
}

function importZone(PDO $db, array $row): void
{
    $lookup = $db->prepare('SELECT 1 FROM zones WHERE slug = ?');
    $lookup->execute([$row['slug']]);
    $change = $lookup->fetchColumn()
        ? 'UPDATE zones SET name = ?, country = ?, image = ?, listed = ?, description = ?, cover = ? WHERE slug = ?'
        : 'INSERT INTO zones (name, country, image, listed, description, cover, slug) VALUES (?, ?, ?, ?, ?, ?, ?)';
    $statement = $db->prepare($change);
    foreach (['name', 'country', 'image', 'listed', 'description'] as $index => $column) {
        $statement->bindValue($index + 1, (string) $row[$column]);
    }
    $statement->bindValue(6, $row['cover'], $row['cover'] === null ? PDO::PARAM_NULL : PDO::PARAM_LOB);
    $statement->bindValue(7, $row['slug']);
    $statement->execute();
}
