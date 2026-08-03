<?php
/**
 * app/Controllers/AgendaController.php
 * ---------------------------------------------------------
 * CRUD del módulo Agenda Tributaria. Se muestran, además de los
 * eventos propios, los próximos vencimientos que ya existen en
 * Declaraciones (solo lectura, para no duplicar información).
 * ---------------------------------------------------------
 */

namespace App\Controllers;

use App\Models\Agenda;
use App\Models\Cliente;
use App\Middleware\AuthMiddleware;
use App\Helpers\SessionHelper;
use App\Helpers\Csrf;

class AgendaController
{
    private const ROLES_VER = ['Administrador', 'Supervisor', 'Asistente', 'Practicante'];
    private const ROLES_EDITAR = ['Administrador', 'Supervisor', 'Asistente'];
    private const ROLES_ELIMINAR = ['Administrador', 'Supervisor'];

    public function index(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);
        $eventos = Agenda::all();
        $vencimientos = Agenda::proximosVencimientos();
        require BASE_PATH . '/app/Views/agenda/index.php';
    }

    public function create(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);
        $evento = null;
        $clientes = Cliente::activos();
        require BASE_PATH . '/app/Views/agenda/form.php';
    }

    public function store(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=agenda');
            exit;
        }

        Agenda::create($_POST);
        SessionHelper::flash('success', 'Evento agregado a la agenda.');
        header('Location: ' . APP_URL . '/index.php?route=agenda');
        exit;
    }

    public function edit(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        $id = (int) ($_GET['id'] ?? 0);
        $evento = Agenda::findById($id);

        if (!$evento) {
            SessionHelper::flash('error', 'Evento no encontrado.');
            header('Location: ' . APP_URL . '/index.php?route=agenda');
            exit;
        }

        $clientes = Cliente::activos();
        require BASE_PATH . '/app/Views/agenda/form.php';
    }

    public function update(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=agenda');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        Agenda::update($id, $_POST);

        SessionHelper::flash('success', 'Evento actualizado.');
        header('Location: ' . APP_URL . '/index.php?route=agenda');
        exit;
    }

    public function delete(): void
    {
        AuthMiddleware::handle(self::ROLES_ELIMINAR);
        $id = (int) ($_GET['id'] ?? 0);
        Agenda::delete($id);
        SessionHelper::flash('success', 'Evento eliminado.');
        header('Location: ' . APP_URL . '/index.php?route=agenda');
        exit;
    }
}
