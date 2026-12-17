<?php
declare(strict_types=1);

/**
 * Tiny JSON-file storage. Runtime data lives in data/runtime/ and is
 * created from data/seed/ on first run (see tools/reset.php).
 */

const TABLES = ['users', 'events', 'orders', 'attempts'];

function storage_init(): void
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }
    foreach (TABLES as $table) {
        $file = DATA_DIR . "/$table.json";
        if (!file_exists($file)) {
            copy(APP_ROOT . "/data/seed/$table.json", $file);
        }
    }
}

function db_read(string $table): array
{
    $file = DATA_DIR . "/$table.json";
    $fh = fopen($file, 'r');
    if ($fh === false) {
        throw new RuntimeException("Cannot open table $table");
    }
    flock($fh, LOCK_SH);
    $raw = stream_get_contents($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    $rows = json_decode($raw ?: '[]', true);
    return is_array($rows) ? $rows : [];
}

function db_write(string $table, array $rows): void
{
    $json = json_encode(array_values($rows), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    file_put_contents(DATA_DIR . "/$table.json", $json . "\n", LOCK_EX);
}

function db_next_id(array $rows): int
{
    return $rows ? max(array_column($rows, 'id')) + 1 : 1;
}

function db_find(string $table, int $id): ?array
{
    foreach (db_read($table) as $row) {
        if ((int)$row['id'] === $id) {
            return $row;
        }
    }
    return null;
}

function db_update(string $table, int $id, array $changes): void
{
    $rows = db_read($table);
    foreach ($rows as $i => $row) {
        if ((int)$row['id'] === $id) {
            $rows[$i] = array_merge($row, $changes);
        }
    }
    db_write($table, $rows);
}
