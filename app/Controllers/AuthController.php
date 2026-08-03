<?php
/**
 * app/Controllers/AuthController.php
 * ---------------------------------------------------------
 * Todo lo relacionado al inicio y cierre de sesión.
 * ---------------------------------------------------------
 */

namespace App\Controllers;

use App\Models\User;
use App\Helpers\SessionHelper;
use App\Helpers\Csrf;

class AuthController
{
    /** Muestra el formulario de login (GET ?route=login). */
    public function showLoginForm(): void
    {
        if (SessionHelper::isLoggedIn()) {
            header('Location: ' . APP_URL . '/index.php?route=dashboard');
            exit;
        }

        $error = SessionHelper::flash('error');
        require BASE_PATH . '/app/Views/auth/login.php';
    }

    /** Procesa el envío del formulario (POST ?route=login.store). */
    public function login(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=login');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = User::findByUsername($username);

        // Mensaje genérico a propósito: no revelamos si fue el usuario
        // o la contraseña lo que falló (buena práctica de seguridad).
        if (!$user || !password_verify($password, $user['password'])) {
            SessionHelper::flash('error', 'Usuario o contraseña incorrectos.');
            header('Location: ' . APP_URL . '/index.php?route=login');
            exit;
        }

        SessionHelper::login($user);
        header('Location: ' . APP_URL . '/index.php?route=dashboard');
        exit;
    }

    public function logout(): void
    {
        SessionHelper::logout();
        header('Location: ' . APP_URL . '/index.php?route=login');
        exit;
    }
}
