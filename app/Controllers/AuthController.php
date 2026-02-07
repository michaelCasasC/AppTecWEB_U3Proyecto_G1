<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class AuthController
{
    public function showLogin(): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: /dashboard');
            exit;
        }
        view('auth.login', ['error' => $_SESSION['auth_error'] ?? null]);
        unset($_SESSION['auth_error']);
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $_SESSION['auth_error'] = 'Completa email y contraseña.';
            header('Location: /login');
            exit;
        }

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['auth_error'] = 'Credenciales incorrectas.';
            header('Location: /login');
            exit;
        }

        unset($user['password']);
        $_SESSION['user'] = $user;
        $_SESSION['auth_error'] = null;

        if ($user['role'] === 'restaurante') {
            header('Location: /restaurants/my');
        } else {
            header('Location: /restaurants');
        }
        exit;
    }

    public function showRegister(): void
    {
        if (!empty($_SESSION['user'])) {
            header('Location: /dashboard');
            exit;
        }
        view('auth.register', [
            'error' => $_SESSION['register_error'] ?? null,
            'old' => $_SESSION['register_old'] ?? [],
        ]);
        unset($_SESSION['register_error'], $_SESSION['register_old']);
    }

    public function register(): void
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $role = ($_POST['role'] ?? '') === 'restaurante' ? 'restaurante' : 'cliente';

        $old = ['name' => $name, 'email' => $email, 'phone' => $phone, 'role' => $role];

        if ($name === '' || $email === '' || $password === '') {
            $_SESSION['register_error'] = 'Nombre, email y contraseña son obligatorios.';
            $_SESSION['register_old'] = $old;
            header('Location: /register');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['register_error'] = 'La contraseña debe tener al menos 6 caracteres.';
            $_SESSION['register_old'] = $old;
            header('Location: /register');
            exit;
        }

        if ($password !== $confirm) {
            $_SESSION['register_error'] = 'Las contraseñas no coinciden.';
            $_SESSION['register_old'] = $old;
            header('Location: /register');
            exit;
        }

        if (User::findByEmail($email)) {
            $_SESSION['register_error'] = 'Ya existe una cuenta con ese email.';
            $_SESSION['register_old'] = $old;
            header('Location: /register');
            exit;
        }

        try {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => $role,
                'phone' => $phone ?: null,
            ]);
        } catch (\Throwable $e) {
            $_SESSION['register_error'] = 'Error al registrar. Intenta de nuevo.';
            $_SESSION['register_old'] = $old;
            header('Location: /register');
            exit;
        }

        $_SESSION['register_success'] = true;
        header('Location: /login');
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool) $params['secure'], (bool) $params['httponly']);
        }
        session_destroy();
        header('Location: /');
        exit;
    }
}
