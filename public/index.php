<?php
/**
 * public/index.php
 * ---------------------------------------------------------
 * Front Controller: ÚNICO punto de entrada de toda la aplicación.
 * Todas las peticiones pasan por aquí, se identifica la ruta
 * pedida (?route=...) y se llama al método del controlador
 * correspondiente, según routes/web.php.
 * ---------------------------------------------------------
 */

require_once __DIR__ . '/../config/config.php';

$routes = require __DIR__ . '/../routes/web.php';

$route = $_GET['route'] ?? 'login';

if (!array_key_exists($route, $routes)) {
    http_response_code(404);
    echo '404 - Ruta no encontrada: ' . htmlspecialchars($route);
    exit;
}

[$controllerClass, $method] = $routes[$route];

$controller = new $controllerClass();
$controller->$method();
