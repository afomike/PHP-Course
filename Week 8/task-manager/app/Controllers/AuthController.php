<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use PDO;

class AuthController
{
    public function __construct(private PDO $pdo)
    {
    }

    public function login(): never
    {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $user = (new User($this->pdo))->findByEmail($email);

        if (!$user || !password_verify($password, (string) $user['password_hash'])) {
            $_SESSION['flash'] = 'Invalid email or password.';
            header('Location: /login');
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = (string) $user['name'];
        $_SESSION['flash'] = 'Welcome back, ' . $user['name'] . '!';
        header('Location: /tasks');
        exit;
    }

    public function register(): never
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $_SESSION['flash'] = 'Provide a name, valid email, and password of at least 8 characters.';
            header('Location: /register');
            exit;
        }

        $model = new User($this->pdo);
        if ($model->findByEmail($email)) {
            $_SESSION['flash'] = 'That email is already registered.';
            header('Location: /register');
            exit;
        }

        $userId = $model->create($name, $email, $password);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_name'] = $name;
        $_SESSION['flash'] = 'Account created successfully.';
        header('Location: /tasks');
        exit;
    }

    public function logout(): never
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
        header('Location: /login');
        exit;
    }
}
