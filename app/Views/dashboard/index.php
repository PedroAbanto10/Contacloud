<?php
/**
 * app/Views/dashboard/index.php
 * ---------------------------------------------------------
 * Dashboard de Fase 1: estructura visual completa, pero con
 * datos vacíos ("—") porque los módulos que alimentan estas
 * cifras (Clientes, Declaraciones, Cobranza...) todavía no
 * existen. Cuando se construyan, solo hay que reemplazar estos
 * valores fijos por consultas reales a la base de datos.
 * ---------------------------------------------------------
 */
require BASE_PATH . '/app/Views/layouts/header.php';
?>

<div class="page-heading">
    <h1>Dashboard</h1>
    <p>Bienvenido, <?= htmlspecialchars($currentUser['name'] ?? '') ?>. Este panel se irá completando con datos reales en las próximas fases.</p>
</div>

<div class="cards-grid">
    <div class="card-kpi">
        <span class="kpi-label">Clientes activos</span>
        <span class="kpi-value"><?= $kpis['clientes_activos'] ?></span>
    </div>
    <div class="card-kpi">
        <span class="kpi-label">Declaraciones pendientes</span>
        <span class="kpi-value"><?= $kpis['declaraciones_pendientes'] ?></span>
    </div>
    <div class="card-kpi">
        <span class="kpi-label">Declaraciones vencidas</span>
        <span class="kpi-value <?= $kpis['declaraciones_vencidas'] > 0 ? 'kpi-alerta' : '' ?>"><?= $kpis['declaraciones_vencidas'] ?></span>
    </div>
    <div class="card-kpi">
        <span class="kpi-label">Cobranza del mes</span>
        <span class="kpi-value">S/ <?= number_format($kpis['cobranza_mes'], 2) ?></span>
    </div>
    <div class="card-kpi">
        <span class="kpi-label">Honorarios pendientes</span>
        <span class="kpi-value">S/ <?= number_format($kpis['honorarios_pendientes'], 2) ?></span>
    </div>
    <div class="card-kpi">
        <span class="kpi-label">Tareas del día</span>
        <span class="kpi-value"><?= $kpis['tareas_hoy'] ?></span>
    </div>
</div>

<div class="panel">
    <h2>Próximos módulos</h2>
    <p>Contabilidad y Planillas se irán habilitando en la próxima fase.</p>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
