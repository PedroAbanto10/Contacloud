<?php
/**
 * app/Controllers/ClienteController.php
 * ---------------------------------------------------------
 * CRUD del módulo Clientes. Accesible para Administrador,
 * Supervisor y Asistente (necesitan ver/registrar clientes
 * en su trabajo diario); solo Administrador y Supervisor
 * pueden eliminar.
 * ---------------------------------------------------------
 */

namespace App\Controllers;

use App\Models\Cliente;
use App\Middleware\AuthMiddleware;
use App\Helpers\SessionHelper;
use App\Helpers\Csrf;

class ClienteController
{
    private const ROLES_VER = ['Administrador', 'Supervisor', 'Asistente', 'Practicante'];
    private const ROLES_EDITAR = ['Administrador', 'Supervisor', 'Asistente'];
    private const ROLES_ELIMINAR = ['Administrador', 'Supervisor'];

    public function index(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);
        $clientes = Cliente::all();
        require BASE_PATH . '/app/Views/clientes/index.php';
    }

    public function create(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);
        $cliente = null;
        require BASE_PATH . '/app/Views/clientes/form.php';
    }

    public function store(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=clientes');
            exit;
        }

        try {
            Cliente::create($_POST);
        } catch (\RuntimeException $e) {
            $error = $e->getMessage();
            $cliente = $_POST;
            require BASE_PATH . '/app/Views/clientes/form.php';
            return;
        }

        SessionHelper::flash('success', 'Cliente registrado correctamente.');
        header('Location: ' . APP_URL . '/index.php?route=clientes');
        exit;
    }

    public function edit(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        $id = (int) ($_GET['id'] ?? 0);
        $cliente = Cliente::findById($id);

        if (!$cliente) {
            SessionHelper::flash('error', 'Cliente no encontrado.');
            header('Location: ' . APP_URL . '/index.php?route=clientes');
            exit;
        }

        require BASE_PATH . '/app/Views/clientes/form.php';
    }

    public function update(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=clientes');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        try {
            Cliente::update($id, $_POST);
        } catch (\RuntimeException $e) {
            $error = $e->getMessage();
            $cliente = $_POST;
            require BASE_PATH . '/app/Views/clientes/form.php';
            return;
        }

        SessionHelper::flash('success', 'Cliente actualizado correctamente.');
        header('Location: ' . APP_URL . '/index.php?route=clientes');
        exit;
    }

    public function delete(): void
    {
        AuthMiddleware::handle(self::ROLES_ELIMINAR);
        $id = (int) ($_GET['id'] ?? 0);
        Cliente::delete($id);
        SessionHelper::flash('success', 'Cliente eliminado.');
        header('Location: ' . APP_URL . '/index.php?route=clientes');
        exit;
    }
}
