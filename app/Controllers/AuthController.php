<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (is_authenticated()) {
            redirect('/dashboard');
        }

        $this->view('auth/login', [
            'title' => 'Login',
            'error' => get_flash('error'),
            'old_email' => get_flash('old_email') ?? '',
        ], 'auth');
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            set_flash('error', 'Email and password are required.');
            set_flash('old_email', $email);
            redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            set_flash('error', 'Invalid email or password.');
            set_flash('old_email', $email);
            redirect('/login');
        }

        $_SESSION['user_id'] = (int) $user['id'];
        session_regenerate_id(true);

        redirect('/dashboard');
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
        }

        session_destroy();
        redirect('/login');
    }
}
