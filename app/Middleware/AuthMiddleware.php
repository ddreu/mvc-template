<?php

declare(strict_types=1);

namespace App\Middleware;

final class AuthMiddleware
{
    public static function handle(): void
    {
        if (!is_authenticated()) {
            set_flash('error', 'Please sign in first.');
            redirect('/login');
        }
    }
}
