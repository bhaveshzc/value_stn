<?php
declare(strict_types=1);

function set_runtime_demo_mode(bool $value = true): void
{
    $GLOBALS['VALUE_STATION_RUNTIME_DEMO_MODE'] = $value;
}

function set_db_connection_error(?string $message): void
{
    $GLOBALS['VALUE_STATION_DB_CONNECTION_ERROR'] = $message;
}

function db_connection_error(): ?string
{
    $message = $GLOBALS['VALUE_STATION_DB_CONNECTION_ERROR'] ?? null;
    return is_string($message) && $message !== '' ? $message : null;
}

function runtime_demo_mode(): bool
{
    return (bool) ($GLOBALS['VALUE_STATION_RUNTIME_DEMO_MODE'] ?? false);
}

function db(): ?PDO
{
    static $pdo = false;

    if ($pdo !== false) {
        return $pdo;
    }

    $config = app_config()['db'];

    try {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['name'],
            $config['charset']
        );

        $pdo = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        set_db_connection_error(null);
    } catch (Throwable $exception) {
        set_db_connection_error($exception->getMessage());
        api_log('db.connect_failed', [
            'host' => $config['host'],
            'port' => $config['port'],
            'database' => $config['name'],
            'user' => $config['user'],
            'error' => $exception->getMessage(),
        ]);
        $pdo = null;
    }

    return $pdo;
}

function db_table_map(): array
{
    static $resolved = false;
    static $tables = [];

    if ($resolved) {
        return $tables;
    }

    $resolved = true;
    $pdo = db();
    if (!$pdo) {
        $tables = [];
        return $tables;
    }

    try {
        $databaseName = app_config()['db']['name'];
        $statement = $pdo->prepare('
            SELECT table_name
            FROM information_schema.tables
            WHERE table_schema = :schema
        ');
        $statement->execute(['schema' => $databaseName]);
        $tables = array_fill_keys(
            array_map(static fn(array $row): string => (string) $row['table_name'], $statement->fetchAll()),
            true
        );
    } catch (Throwable $exception) {
        $tables = [];
    }

    return $tables;
}

function db_has_table(string $tableName): bool
{
    return isset(db_table_map()[$tableName]);
}

function db_has_tables(array $tableNames): bool
{
    foreach ($tableNames as $tableName) {
        if (!db_has_table((string) $tableName)) {
            return false;
        }
    }

    return true;
}

function current_database_name(): ?string
{
    static $databaseName = false;

    if ($databaseName !== false) {
        return $databaseName;
    }

    $pdo = db();
    if (!$pdo) {
        $databaseName = null;
        return $databaseName;
    }

    try {
        $value = $pdo->query('SELECT DATABASE()')->fetchColumn();
        $databaseName = $value !== false ? (string) $value : null;
    } catch (Throwable $exception) {
        $databaseName = null;
    }

    return $databaseName;
}

function db_missing_tables(array $tableNames): array
{
    return array_values(array_filter(
        array_map(static fn($tableName): string => (string) $tableName, $tableNames),
        static fn(string $tableName): bool => !db_has_table($tableName)
    ));
}

function schema_is_ready(): bool
{
    return db_has_tables([
        'hero_slides',
        'products',
        'product_images',
        'product_variants',
        'site_settings',
        'instagram_videos',
    ]);
}

function require_db(array $requiredTables = []): PDO
{
    $pdo = db();

    if (!$pdo) {
        api_log('db.required_missing_connection', [
            'error' => db_connection_error(),
        ]);
        json_error('Database error', 503);
    }

    if ($requiredTables && !db_has_tables($requiredTables)) {
        $missingTables = implode(', ', db_missing_tables($requiredTables));
        json_error(
            sprintf(
                'Database schema incomplete. Missing required table(s): %s. Import database/schema.sql and database/seed.sql.',
                $missingTables
            ),
            503
        );
    }

    return $pdo;
}

function is_demo_mode(array $requiredTables = []): bool
{
    if (db() === null) {
        return true;
    }

    if ($requiredTables) {
        return !db_has_tables($requiredTables) || runtime_demo_mode();
    }

    return !schema_is_ready() || runtime_demo_mode();
}

function data_source_label(array $requiredTables = []): string
{
    return is_demo_mode($requiredTables) ? 'fallback' : 'database';
}
