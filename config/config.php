<?php

declare(strict_types=1);

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$basePath = preg_replace('#/public/index\.php$#', '', $scriptName) ?? '';
$basePath = preg_replace('#/index\.php$#', '', $basePath) ?? $basePath;
$basePath = rtrim($basePath, '/');

return [
    'app_name' => 'PHP MVC Starter',
    'base_url' => $basePath,
];
