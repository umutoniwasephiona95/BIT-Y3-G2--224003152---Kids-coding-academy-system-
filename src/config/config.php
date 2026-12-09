<?php
// Defaults can be overridden by environment variables or src/config/config.local.php (git-ignored).
$config = [
    'db' => [
        'driver'      => getenv('DB_DRIVER') ?: 'mysql',   // 'sqlite' is used only by tests
        'host'        => getenv('DB_HOST') ?: '127.0.0.1',
        'port'        => getenv('DB_PORT') ?: '3306',
        'name'        => getenv('DB_NAME') ?: 'kids_academy',
        'user'        => getenv('DB_USER') ?: 'root',          // XAMPP default
        'pass'        => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',   // XAMPP default: empty
        'sqlite_path' => getenv('DB_SQLITE') ?: '',
    ],
    'session_timeout' => 1800,                              // seconds of inactivity
    'log_dir'         => dirname(__DIR__, 2) . '/storage/logs',
];
$local = __DIR__ . '/config.local.php';
if (is_file($local)) {
    $config = array_replace_recursive($config, require $local);
}
return $config;