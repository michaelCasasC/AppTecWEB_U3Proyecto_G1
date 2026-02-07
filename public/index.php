<?php

declare(strict_types=1);

/**
 * AnyPlace - Front controller
 * Todas las peticiones pasan por aquí (configurar Herd/Apache/Nginx rewrite a este archivo).
 */

// Cargar variables de entorno si existe .env (opcional para Herd)
$envPath = dirname(__DIR__) . '/.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            [$name, $value] = explode('=', $line, 2);
            $_ENV[trim($name)] = trim($value, " \t\n\r\0\x0B\"'");
        }
    }
}

// Autoload simple (sin Composer)
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require $file;
});

require dirname(__DIR__) . '/app/helpers.php';

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ruta solicitada (sin query string y sin script name)
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($requestUri, PHP_URL_PATH);
$path = '/' . trim($path, '/');
if ($path === '') $path = '/';

// Si es un archivo estático, dejar que el servidor lo sirva (cuando doc root es public/)
// No hacer return false para no romper el flujo si el servidor no reenvía
$ext = pathinfo($path, PATHINFO_EXTENSION);
if ($ext && in_array(strtolower($ext), ['css', 'js', 'ico', 'png', 'jpg', 'jpeg', 'gif', 'webp', 'svg', 'woff', 'woff2'], true)) {
    if (file_exists(__DIR__ . $path)) {
        return false;
    }
}

require dirname(__DIR__) . '/routes/web.php';
