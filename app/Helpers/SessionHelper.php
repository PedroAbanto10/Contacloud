<?php
/**
 * app/Helpers/SessionHelper.php
 * ---------------------------------------------------------
 * Todo lo relacionado a la sesión del usuario logueado:
 * guardar/leer quién está logueado, verificar su rol,
 * cerrar sesión y manejar "mensajes flash" (avisos de
 * éxito/error que se muestran una sola vez tras una redirección).
 * ---------------------------------------------------------
 */

namespace App\Helpers;

class SessionHelper
{
    /** Guarda los datos mínimos del usuario en sesión tras un login correcto. */
    public static function login(array $user): void
    {
        // Se regenera el ID de sesión al iniciar sesión (buena práctica de seguridad,
        // evita ataques de "session fixation").
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'       => $user['id'],
            'name'     => $user['name'],
            'username' => $user['username'],
            'role'     => $user['role'], // nombre del rol, ej. "Administrador"
        ];
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user']);
    }

    /** ¿El usuario logueado tiene alguno de estos roles? */
    public static function hasRole(array $roles): bool
    {
        return self::isLoggedIn() && in_array($_SESSION['user']['role'], $roles, true);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    /**
     * Mensajes flash: se guardan antes de una redirección y se leen
     * (y borran) una sola vez en la siguiente página.
     * Uso para guardar:  SessionHelper::flash('error', 'Algo salió mal');
     * Uso para leer:     $msg = SessionHelper::flash('error');
     */
    public static function flash(string $key, ?string $message = null): ?string
    {
        if ($message !== null) {
            $_SESSION['flash'][$key] = $message;
            return null;
        }

        $value = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $value;
    }
}
