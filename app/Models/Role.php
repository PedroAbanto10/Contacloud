<?php
/**
 * app/Models/Role.php
 * ---------------------------------------------------------
 * Acceso a la tabla `roles` (catálogo fijo: Administrador,
 * Supervisor, Asistente, Practicante...). Se usa para llenar
 * el <select> del formulario de Usuarios.
 * ---------------------------------------------------------
 */

namespace App\Models;

use App\Config\Database;

class Role
{
    public static function all(): array
    {
        $db = Database::getConnection();
        return $db->query('SELECT * FROM roles ORDER BY id ASC')->fetchAll();
    }
}
