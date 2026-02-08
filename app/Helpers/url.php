<?php

declare(strict_types=1);

function config(string $key, mixed $default = null): mixed
{
    $config = $GLOBALS['config'] ?? [];
    return $config[$key] ?? $default;
}

function url(string $path = ''): string
{
    $base = (string) config('base_url', '');
    $base = rtrim($base, '/');

    $cleanPath = trim($path);
    if ($cleanPath === '' || $cleanPath === '/') {
        return $base !== '' ? $base . '/' : '/';
    }

    $cleanPath = '/' . ltrim($cleanPath, '/');

    return $base . $cleanPath;
}

function asset(string $path = ''): string
{
    $cleanPath = trim($path, '/');
    return url('/assets/' . $cleanPath);
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}
