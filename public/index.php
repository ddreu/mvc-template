<?php

declare(strict_types=1);

define('ROOT', dirname(__DIR__));

$GLOBALS['config'] = require ROOT . '/config/config.php';

require ROOT . '/app/Helpers/session.php';
require ROOT . '/app/Helpers/url.php';

session_start_secure();

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $path = ROOT . '/app/' . str_replace('\\', '/', $relative) . '.php';

    if (file_exists($path)) {
        require $path;
    }
});

$app = new App\Core\App();
$app->run();
