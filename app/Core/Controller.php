<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'main', int $status = 200): void
    {
        View::render($view, $data, $layout, $status);
    }
}
