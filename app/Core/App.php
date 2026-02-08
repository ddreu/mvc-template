<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Middleware\AuthMiddleware;

final class App
{
    private Router $router;

    public function __construct()
    {
        $this->router = new Router();
        $this->registerRoutes();
    }

    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';

        $this->router->dispatch($method, $uri);
    }

    private function registerRoutes(): void
    {
        $this->router->get('/', static function (): void {
            redirect('/dashboard');
        });

        $this->router->get('/login', [AuthController::class, 'showLogin']);
        $this->router->post('/login', [AuthController::class, 'login']);

        $this->router->post('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);
        $this->router->get('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

        $this->router->get('/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);
    }
}
