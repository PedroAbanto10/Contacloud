<?php
/**
 * app/Middleware/AuthMiddleware.php
 * ---------------------------------------------------------
 * Se llama al inicio de cualquier método de controlador que
 * requiera estar logueado (y, opcionalmente, tener un rol
 * específico). Si no se cumple, redirige y detiene la ejecución.
 *
 * Uso:
 *   AuthMiddleware::handle();                          // cualquier usuario logueado
 *   AuthMiddleware::handle(['Administrador']);          // solo Administrador
 *   AuthMiddleware::handle(['Administrador','Supervisor']); // varios roles
 * ---------------------------------------------------------
 */

namespace App\Middleware;

use App\Helpers\SessionHelper;

class AuthMiddleware
{
    public static function handle(array $allowedRoles = []): void
    {
        if (!SessionHelper::isLoggedIn()) {
            header('Location: ' . APP_URL . '/index.php?route=login');
            exit;
        }

        if (!empty($allowedRoles) && !SessionHelper::hasRole($allowedRoles)) {
            SessionHelper::flash('error', 'No tienes permisos para acceder a este módulo.');
            header('Location: ' . APP_URL . '/index.php?route=dashboard');
            exit;
        }
    }
}
