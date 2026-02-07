<?php

declare(strict_types=1);

function redirect(string $url, int $code = 302): void
{
    header('Location: ' . $url, true, $code);
    exit;
}

function auth_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $viewPath = dirname(__DIR__) . '/resources/views/' . str_replace('.', '/', $name) . '.php';
    if (!is_file($viewPath)) {
        throw new \RuntimeException("Vista no encontrada: {$name}");
    }
    require $viewPath;
}

function e(?string $s): string
{
    return $s === null ? '' : htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function asset(string $path): string
{
    return '/' . ltrim($path, '/');
}
