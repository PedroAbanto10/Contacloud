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

    // ---- Próxima fase (Fase 3) ----
    // 'contabilidad'  => [ContabilidadController::class, 'index'],
    // 'cobranza'      => [CobranzaController::class, 'index'],
    // 'documentos'    => [DocumentoController::class, 'index'],
];
