<?php
/**
 * routes/web.php
 * ---------------------------------------------------------
 * Tabla de rutas: relaciona ?route=xxx con [Controlador, método].
 * public/index.php lee este archivo y despacha la ruta pedida.
 * ---------------------------------------------------------
 */

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\UserController;
use App\Controllers\ClienteController;
use App\Controllers\DeclaracionController;
use App\Controllers\AgendaController;
use App\Controllers\TareaController;
use App\Controllers\FacturaController;
use App\Controllers\DocumentoController;
use App\Controllers\ReporteController;

return [
    // Autenticación
    'login'        => [AuthController::class, 'showLoginForm'],
    'login.store'  => [AuthController::class, 'login'],
    'logout'       => [AuthController::class, 'logout'],

    // Dashboard
    'dashboard'    => [DashboardController::class, 'index'],

    // Usuarios (Fase 1)
    'users'        => [UserController::class, 'index'],
    'users.create' => [UserController::class, 'create'],
    'users.store'  => [UserController::class, 'store'],
    'users.edit'   => [UserController::class, 'edit'],
    'users.update' => [UserController::class, 'update'],
    'users.delete' => [UserController::class, 'delete'],

    // Clientes (Fase 2 — base para Declaraciones/Agenda/Tareas)
    'clientes'        => [ClienteController::class, 'index'],
    'clientes.create' => [ClienteController::class, 'create'],
    'clientes.store'  => [ClienteController::class, 'store'],
    'clientes.edit'   => [ClienteController::class, 'edit'],
    'clientes.update' => [ClienteController::class, 'update'],
    'clientes.delete' => [ClienteController::class, 'delete'],

    // Declaraciones (Fase 2)
    'declaraciones'        => [DeclaracionController::class, 'index'],
    'declaraciones.create' => [DeclaracionController::class, 'create'],
    'declaraciones.store'  => [DeclaracionController::class, 'store'],
    'declaraciones.edit'   => [DeclaracionController::class, 'edit'],
    'declaraciones.update' => [DeclaracionController::class, 'update'],
    'declaraciones.delete' => [DeclaracionController::class, 'delete'],

    // Agenda Tributaria (Fase 2)
    'agenda'        => [AgendaController::class, 'index'],
    'agenda.create' => [AgendaController::class, 'create'],
    'agenda.store'  => [AgendaController::class, 'store'],
    'agenda.edit'   => [AgendaController::class, 'edit'],
    'agenda.update' => [AgendaController::class, 'update'],
    'agenda.delete' => [AgendaController::class, 'delete'],

    // Gestión de Tareas (Fase 2)
    'tareas'        => [TareaController::class, 'index'],
    'tareas.create' => [TareaController::class, 'create'],
    'tareas.store'  => [TareaController::class, 'store'],
    'tareas.edit'   => [TareaController::class, 'edit'],
    'tareas.update' => [TareaController::class, 'update'],
    'tareas.delete' => [TareaController::class, 'delete'],

    // Cobranza (Fase 3)
    'cobranza'        => [FacturaController::class, 'index'],
    'cobranza.create' => [FacturaController::class, 'create'],
    'cobranza.store'  => [FacturaController::class, 'store'],
    'cobranza.edit'   => [FacturaController::class, 'edit'],
    'cobranza.update' => [FacturaController::class, 'update'],
    'cobranza.pagar'  => [FacturaController::class, 'pagar'],
    'cobranza.delete' => [FacturaController::class, 'delete'],

    // Documentos (Fase 3)
    'documentos'          => [DocumentoController::class, 'index'],
    'documentos.upload'   => [DocumentoController::class, 'upload'],
    'documentos.download' => [DocumentoController::class, 'download'],
    'documentos.delete'   => [DocumentoController::class, 'delete'],

    // Reportes (Fase 3)
    'reportes'        => [ReporteController::class, 'index'],
    'reportes.export' => [ReporteController::class, 'export'],

    // ---- Próxima fase (Fase 4) ----
    // 'contabilidad' => [ContabilidadController::class, 'index'],
    // 'planillas'    => [PlanillaController::class, 'index'],
];
