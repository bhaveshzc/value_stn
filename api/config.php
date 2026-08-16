<?php
declare(strict_types=1);

<<<<<<< HEAD
function load_env_file(string $path): void
{
    if (!is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) {
            continue;
        }

        [$name, $value] = array_map('trim', explode('=', $line, 2));
        if ($name === '' || getenv($name) !== false) {
            continue;
        }

        $value = trim($value, "\"'");
        putenv($name . '=' . $value);
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}

=======
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
function app_config(): array
{
    static $config = null;

    if ($config !== null) {
        return $config;
    }

<<<<<<< HEAD
    load_env_file(dirname(__DIR__) . '/.env');

=======
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
    $config = [
        'db' => [
            'host' => getenv('DB_HOST') ?: 'localhost',
            'port' => getenv('DB_PORT') ?: '3306',
            'name' => getenv('DB_NAME') ?: 'value_station',
            'user' => getenv('DB_USER') ?: 'root',
            'pass' => getenv('DB_PASS') ?: '',
            'charset' => 'utf8mb4',
        ],
<<<<<<< HEAD
        'admin_api_token' => getenv('ADMIN_API_TOKEN') ?: '',
=======
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
    ];

    return $config;
}
