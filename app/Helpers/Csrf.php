<?php
/**
 * app/Helpers/Csrf.php
 * ---------------------------------------------------------
 * Protección CSRF (Cross-Site Request Forgery) para todos los
 * formularios que modifican datos (login, crear/editar/eliminar
 * usuarios, etc). Cada formulario incluye un token oculto que se
 * valida al recibir el POST.
 * ---------------------------------------------------------
 */

namespace App\Helpers;

class Csrf
{
    /** Genera (o reutiliza) el token de la sesión actual. */
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /** Compara el token recibido del formulario con el de la sesión. */
    public static function verify(?string $token): bool
    {
        return isset($_SESSION['csrf_token'])
            && $token !== null
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
