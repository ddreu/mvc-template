<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $view, array $data = [], string $layout = 'main', int $status = 200): void
    {
        http_response_code($status);

        $viewPath = ROOT . '/app/Views/' . $view . '.php';
        $layoutPath = ROOT . '/app/Views/layouts/' . $layout . '.php';

        if (!file_exists($viewPath)) {
            throw new \RuntimeException('View not found: ' . $viewPath);
        }

        if (!file_exists($layoutPath)) {
            throw new \RuntimeException('Layout not found: ' . $layoutPath);
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewPath;
        $content = (string) ob_get_clean();

        require $layoutPath;
    }
}
