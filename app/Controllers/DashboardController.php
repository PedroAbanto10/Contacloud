<?php
/**
 * app/Controllers/DashboardController.php
 * ---------------------------------------------------------
 * Panel principal. Desde la Fase 2, ya muestra datos REALES
 * para los módulos que existen (Clientes, Declaraciones, Tareas).
 * Cobranza y Honorarios siguen en "—" hasta la Fase 3, cuando
 * exista el módulo de Cobranza.
 * ---------------------------------------------------------
 */

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\Cliente;
use App\Models\Declaracion;
use App\Models\Tarea;
use App\Models\Factura;

class DashboardController
{
    public function index(): void
    {
        AuthMiddleware::handle(); // cualquier usuario logueado puede ver el dashboard

        $kpis = [
            'clientes_activos'          => Cliente::countActivos(),
            'declaraciones_pendientes'  => Declaracion::countPendientes(),
            'declaraciones_vencidas'    => Declaracion::countVencidas(),
            'tareas_hoy'                => Tarea::countHoy(),
            'cobranza_mes'              => Factura::sumCobranzaMes(),
            'honorarios_pendientes'     => Factura::sumHonorariosPendientes(),
        ];

        require BASE_PATH . '/app/Views/dashboard/index.php';
    }
}
