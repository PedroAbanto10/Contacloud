<?php
/**
 * app/Controllers/TareaController.php
 * ---------------------------------------------------------
 * CRUD del módulo Gestión de Tareas. Todos los roles internos
 * pueden ver y gestionar sus propias tareas; Administrador y
 * Supervisor pueden eliminar cualquiera.
 * ---------------------------------------------------------
 */

namespace App\Controllers;

use App\Models\Tarea;
use App\Models\Cliente;
use App\Models\User;
use App\Middleware\AuthMiddleware;
use App\Helpers\SessionHelper;
use App\Helpers\Csrf;

class TareaController
{
    private const ROLES_VER = ['Administrador', 'Supervisor', 'Asistente', 'Practicante'];
    private const ROLES_ELIMINAR = ['Administrador', 'Supervisor'];

    public function index(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);
        $tareas = Tarea::all();
        require BASE_PATH . '/app/Views/tareas/index.php';
    }

    public function create(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);
        $tarea = null;
        $usuarios = User::all();
        $clientes = Cliente::activos();
        require BASE_PATH . '/app/Views/tareas/form.php';
    }

    public function store(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=tareas');
            exit;
        }

        Tarea::create($_POST);
        SessionHelper::flash('success', 'Tarea creada correctamente.');
        header('Location: ' . APP_URL . '/index.php?route=tareas');
        exit;
    }

    public function edit(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);

        $id = (int) ($_GET['id'] ?? 0);
        $tarea = Tarea::findById($id);

        if (!$tarea) {
            SessionHelper::flash('error', 'Tarea no encontrada.');
            header('Location: ' . APP_URL . '/index.php?route=tareas');
            exit;
        }

        $usuarios = User::all();
        $clientes = Cliente::activos();
        require BASE_PATH . '/app/Views/tareas/form.php';
    }

    public function update(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=tareas');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        Tarea::update($id, $_POST);

        SessionHelper::flash('success', 'Tarea actualizada.');
        header('Location: ' . APP_URL . '/index.php?route=tareas');
        exit;
    }

    public function delete(): void
    {
        AuthMiddleware::handle(self::ROLES_ELIMINAR);
        $id = (int) ($_GET['id'] ?? 0);
        Tarea::delete($id);
        SessionHelper::flash('success', 'Tarea eliminada.');
        header('Location: ' . APP_URL . '/index.php?route=tareas');
        exit;
    }
}
