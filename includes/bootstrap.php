<?php
declare(strict_types=1);

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

function loadEnv(string $path): array
{
    $values = [];
    if (!is_readable($path)) {
        return $values;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = array_map('trim', explode('=', $line, 2));
        $value = trim($value, "\"'");
        $values[$key] = $value;
    }
    return $values;
}

$env = loadEnv(dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . '.env');
$example = require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.example.php';
$localPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'config.local.php';
$local = is_readable($localPath) ? require $localPath : [];

$config = $example;
foreach (['db', 'app', 'omniroute'] as $section) {
    if (isset($local[$section]) && is_array($local[$section])) {
        $config[$section] = array_merge($config[$section], $local[$section]);
    }
}

$config['db']['host'] = $env['DB_HOST'] ?? $config['db']['host'];
$config['db']['port'] = $env['DB_PORT'] ?? $config['db']['port'];
$config['db']['name'] = $env['DB_NAME'] ?? $config['db']['name'];
$config['db']['user'] = $env['DB_USER'] ?? $config['db']['user'];
$config['db']['password'] = $env['DB_PASSWORD'] ?? $config['db']['password'];
$config['app']['base_url'] = $env['APP_BASE_URL'] ?? $config['app']['base_url'];
$config['omniroute']['endpoint'] = $env['OMNIROUTE_ENDPOINT'] ?? $config['omniroute']['endpoint'];
$config['omniroute']['api_key'] = $env['OMNIROUTE_API_KEY'] ?? $config['omniroute']['api_key'];
$config['omniroute']['model'] = $env['OMNIROUTE_MODEL'] ?? $config['omniroute']['model'];
$config['omniroute']['timeout'] = (int)($env['OMNIROUTE_TIMEOUT'] ?? $config['omniroute']['timeout']);
$config['ai_enabled'] = strtolower(trim((string)($env['AI_ENABLED'] ?? 'true'))) === 'true';
