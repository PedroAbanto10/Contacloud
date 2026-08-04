<?php
/**
 * app/Controllers/FacturaController.php
 * ---------------------------------------------------------
 * CRUD del módulo Cobranza (facturas de honorarios).
 * Ver: todos los roles internos. Crear/editar/marcar pagada:
 * Admin, Supervisor, Asistente. Eliminar: solo Admin/Supervisor.
 * ---------------------------------------------------------
 */

namespace App\Controllers;

use App\Models\Factura;
use App\Models\Cliente;
use App\Middleware\AuthMiddleware;
use App\Helpers\SessionHelper;
use App\Helpers\Csrf;

class FacturaController
{
    private const ROLES_VER = ['Administrador', 'Supervisor', 'Asistente', 'Practicante'];
    private const ROLES_EDITAR = ['Administrador', 'Supervisor', 'Asistente'];
    private const ROLES_ELIMINAR = ['Administrador', 'Supervisor'];

    public function index(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);
        $facturas = Factura::all();
        require BASE_PATH . '/app/Views/cobranza/index.php';
    }

    public function create(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);
        $factura = null;
        $clientes = Cliente::activos();
        require BASE_PATH . '/app/Views/cobranza/form.php';
    }

    public function store(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=cobranza');
            exit;
        }

        Factura::create($_POST);
        SessionHelper::flash('success', 'Factura registrada correctamente.');
        header('Location: ' . APP_URL . '/index.php?route=cobranza');
        exit;
    }

    public function edit(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        $id = (int) ($_GET['id'] ?? 0);
        $factura = Factura::findById($id);

        if (!$factura) {
            SessionHelper::flash('error', 'Factura no encontrada.');
            header('Location: ' . APP_URL . '/index.php?route=cobranza');
            exit;
        }

        $clientes = Cliente::activos();
        require BASE_PATH . '/app/Views/cobranza/form.php';
    }

    public function update(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=cobranza');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        Factura::update($id, $_POST);

        SessionHelper::flash('success', 'Factura actualizada.');
        header('Location: ' . APP_URL . '/index.php?route=cobranza');
        exit;
    }

    /** Acción específica: registrar el pago de una factura. */
    public function pagar(): void
    {
        AuthMiddleware::handle(self::ROLES_EDITAR);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=cobranza');
            exit;
        }

        $id          = (int) ($_POST['id'] ?? 0);
        $fechaPago   = $_POST['fecha_pago'] ?? date('Y-m-d');
        $metodoPago  = $_POST['metodo_pago'] ?? 'Transferencia';

        Factura::marcarPagada($id, $fechaPago, $metodoPago);

        SessionHelper::flash('success', 'Pago registrado correctamente.');
        header('Location: ' . APP_URL . '/index.php?route=cobranza');
        exit;
    }

    public function delete(): void
    {
        AuthMiddleware::handle(self::ROLES_ELIMINAR);
        $id = (int) ($_GET['id'] ?? 0);
        Factura::delete($id);
        SessionHelper::flash('success', 'Factura eliminada.');
        header('Location: ' . APP_URL . '/index.php?route=cobranza');
        exit;
    }
}
