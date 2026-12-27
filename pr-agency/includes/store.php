<?php
declare(strict_types=1);

/**
 * Файловое хранилище данных (JSON).
 * На XAMPP структура совпадает с таблицами из sql/schema.sql,
 * поэтому при необходимости слой легко переключается на MySQL через PDO.
 */
final class Store
{
    private static array $cache = [];

    public static function path(string $name): string
    {
        return DATA_DIR . '/' . $name . '.json';
    }

    public static function all(string $name): array
    {
        if (!isset(self::$cache[$name])) {
            $file = self::path($name);
            self::$cache[$name] = is_file($file)
                ? (json_decode((string)file_get_contents($file), true) ?: [])
                : [];
        }
        return self::$cache[$name];
    }

    public static function save(string $name, array $rows): void
    {
        if (!is_dir(DATA_DIR)) {
            mkdir(DATA_DIR, 0775, true);
        }
        $json = json_encode(array_values($rows), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        file_put_contents(self::path($name), $json, LOCK_EX);
        self::$cache[$name] = array_values($rows);
    }

    public static function find(string $name, int $id): ?array
    {
        foreach (self::all($name) as $row) {
            if ((int)($row['id'] ?? 0) === $id) {
                return $row;
            }
        }
        return null;
    }

    public static function bySlug(string $name, string $slug): ?array
    {
        foreach (self::all($name) as $row) {
            if (($row['slug'] ?? '') === $slug) {
                return $row;
            }
        }
        return null;
    }

    public static function nextId(string $name): int
    {
        $max = 0;
        foreach (self::all($name) as $row) {
            $max = max($max, (int)($row['id'] ?? 0));
        }
        return $max + 1;
    }

    public static function insert(string $name, array $row): array
    {
        $rows = self::all($name);
        $row['id'] = $row['id'] ?? self::nextId($name);
        $rows[] = $row;
        self::save($name, $rows);
        return $row;
    }

    public static function update(string $name, int $id, array $changes): ?array
    {
        $rows = self::all($name);
        foreach ($rows as $i => $row) {
            if ((int)$row['id'] === $id) {
                $rows[$i] = array_merge($row, $changes);
                self::save($name, $rows);
                return $rows[$i];
            }
        }
        return null;
    }

    public static function sorted(string $name, string $field = 'date', bool $desc = true, int $limit = 0): array
    {
        $rows = self::all($name);
        usort($rows, fn($a, $b) => $desc
            ? strcmp((string)($b[$field] ?? ''), (string)($a[$field] ?? ''))
            : strcmp((string)($a[$field] ?? ''), (string)($b[$field] ?? '')));
        return $limit > 0 ? array_slice($rows, 0, $limit) : $rows;
    }
}
