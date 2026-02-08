<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $user = (new User())->findById($userId);

        if (!$user) {
            set_flash('error', 'Your session is invalid. Please sign in again.');
            redirect('/logout');
        }

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'user' => $user,
        ], 'main');
    }
}
