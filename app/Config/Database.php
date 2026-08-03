<?php
/**
 * app/Config/Database.php
 * ---------------------------------------------------------
 * Conexión única (patrón Singleton) a la base de datos MySQL
 * usando PDO. Todos los modelos usan Database::getConnection()
 * en vez de abrir su propia conexión.
 * ---------------------------------------------------------
 */

namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            try {
                $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

                self::$connection = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // lanza excepción en errores SQL
                    PDO::ATTR_DEFAULT_FETCH_MODE  => PDO::FETCH_ASSOC,       // resultados como arrays asociativos
                    PDO::ATTR_EMULATE_PREPARES    => false,                 // usa prepared statements reales (más seguro)
                ]);
            } catch (PDOException $e) {
                die('Error de conexión a la base de datos: ' . $e->getMessage());
            }
        }

        return self::$connection;
    }
}
