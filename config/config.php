<?php
/**
 * config/config.php
 * ---------------------------------------------------------
 * Configuración global de la aplicación ContaCloudPerú.
 * Se carga una sola vez, desde public/index.php, antes de
 * despachar cualquier ruta.
 * ---------------------------------------------------------
 */

// Mostrar errores en desarrollo. Cambiar a 0 en producción.
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Sesiones (usadas para login, roles y mensajes flash)
session_start();

// ==================== BASE DE DATOS ====================
define('DB_HOST', 'localhost');
define('DB_NAME', 'contacloudperu');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ==================== APLICACIÓN ====================
define('APP_NAME', 'ContaCloudPerú');

// IMPORTANTE: ajusta esta URL a donde realmente esté publicado el proyecto.
// Ejemplo en local con XAMPP/WAMP: http://localhost/contacloudperu/public
// Ejemplo en producción: https://www.contacloudpe.com
define('APP_URL', 'http://localhost:8080/contacloud/public');

// Ruta absoluta a la raíz del proyecto (una carpeta arriba de /config)
define('BASE_PATH', dirname(__DIR__));

// ==================== AUTOLOADER ====================
// Autoloader simple, estilo PSR-4, para todas las clases bajo el
// namespace App\... (Config, Controllers, Models, Helpers, Middleware).
// Ejemplo: App\Models\User  ->  BASE_PATH/app/Models/User.php
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) === 0) {
        $relative = substr($class, strlen($prefix));
        $path = BASE_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
        if (file_exists($path)) {
            require $path;
        }
    }
});
