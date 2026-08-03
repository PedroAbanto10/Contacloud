<?php
/**
 * app/Controllers/DeclaracionController.php
 * ---------------------------------------------------------
 * CRUD del módulo Declaraciones. Ver: todos los roles internos.
 * Crear/Editar: Administrador, Supervisor, Asistente (quienes
 * realmente preparan declaraciones). Eliminar: solo Admin/Supervisor.
 * ---------------------------------------------------------
 */

namespace App\Controllers;

use App\Models\Declaracion;
use App\Models\Cliente;
use App\Models\User;
use App\Middleware\AuthMiddleware;
use App\Helpers\SessionHelper;
use App\Helpers\Csrf;

class DeclaracionController
{
    private const ROLES_VER = ['Administrador', 'Supervisor', 'Asistente', 'Practicante'];
    private const ROLES_EDITAR = ['Administrador', 'Supervisor', 'Asistente'];
    private const ROLES_ELIMINAR = ['Administrador', 'Supervisor'];

    public function index(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);
        $declaraciones = Declaracion::all();
        require BASE_PATH . '/app/Views/declaraciones/index.php';
    }

    public function create(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);
        $declaracion = null;
        $clientes = Cliente::activos();
        $usuarios = User::all();
        require BASE_PATH . '/app/Views/declaraciones/form.php';
    }

    public function store(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=declaraciones');
            exit;
        }

        Declaracion::create($_POST);

        SessionHelper::flash('success', 'Declaración registrada correctamente.');
        header('Location: ' . APP_URL . '/index.php?route=declaraciones');
        exit;
    }

    public function edit(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        $id = (int) ($_GET['id'] ?? 0);
        $declaracion = Declaracion::findById($id);

        if (!$declaracion) {
            SessionHelper::flash('error', 'Declaración no encontrada.');
            header('Location: ' . APP_URL . '/index.php?route=declaraciones');
            exit;
        }

        $clientes = Cliente::activos();
        $usuarios = User::all();
        require BASE_PATH . '/app/Views/declaraciones/form.php';
    }

    public function update(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=declaraciones');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        Declaracion::update($id, $_POST);

        SessionHelper::flash('success', 'Declaración actualizada correctamente.');
        header('Location: ' . APP_URL . '/index.php?route=declaraciones');
        exit;
    }

    public function delete(): void
    {
        AuthMiddleware::handle(self::ROLES_ELIMINAR);
        $id = (int) ($_GET['id'] ?? 0);
        Declaracion::delete($id);
        SessionHelper::flash('success', 'Declaración eliminada.');
        header('Location: ' . APP_URL . '/index.php?route=declaraciones');
        exit;
    }
}
