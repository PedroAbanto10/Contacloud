<?php require BASE_PATH . '/app/Views/layouts/header.php'; ?>

<div class="page-heading">
    <h1>Reportes</h1>
    <p>Indicadores calculados en vivo. Exporta cualquiera a CSV (se abre directo en Excel).</p>
</div>

<div class="cards-grid">
    <div class="card-kpi">
        <span class="kpi-label">Clientes activos</span>
        <span class="kpi-value"><?= $resumen['clientes_activos'] ?></span>
    </div>
    <div class="card-kpi">
        <span class="kpi-label">Declaraciones pendientes</span>
        <span class="kpi-value"><?= $resumen['declaraciones_pendientes'] ?></span>
    </div>
    <div class="card-kpi">
        <span class="kpi-label">Declaraciones vencidas</span>
        <span class="kpi-value <?= $resumen['declaraciones_vencidas'] > 0 ? 'kpi-alerta' : '' ?>"><?= $resumen['declaraciones_vencidas'] ?></span>
    </div>
    <div class="card-kpi">
        <span class="kpi-label">Cobranza del mes</span>
        <span class="kpi-value">S/ <?= number_format($resumen['cobranza_mes'], 2) ?></span>
    </div>
    <div class="card-kpi">
        <span class="kpi-label">Honorarios pendientes</span>
        <span class="kpi-value">S/ <?= number_format($resumen['honorarios_pendientes'], 2) ?></span>
    </div>
</div>

<div class="panel" style="margin-bottom:20px;">
    <h2>Exportar reportes</h2>
    <p style="margin-bottom:14px;">Cada botón descarga un archivo .csv listo para abrir en Excel.</p>
    <div class="botones-exportar">
        <a class="btn-secondary" href="<?= APP_URL ?>/index.php?route=reportes.export&tipo=clientes">⬇ Clientes</a>
        <a class="btn-secondary" href="<?= APP_URL ?>/index.php?route=reportes.export&tipo=declaraciones">⬇ Declaraciones</a>
        <a class="btn-secondary" href="<?= APP_URL ?>/index.php?route=reportes.export&tipo=facturas">⬇ Facturas / Cobranza</a>
        <a class="btn-secondary" href="<?= APP_URL ?>/index.php?route=reportes.export&tipo=tareas">⬇ Tareas</a>
    </div>
</div>

<div class="panel">
    <h2>Rentabilidad por cliente</h2>
    <table class="table">
        <thead>
            <tr><th>Cliente</th><th>RUC</th><th>Total facturado</th><th>Total cobrado</th><th>Pendiente</th></tr>
        </thead>
        <tbody>
            <?php if (empty($rentabilidad)): ?>
                <tr><td colspan="5" class="empty-row">Todavía no hay facturación registrada.</td></tr>
            <?php endif; ?>
            <?php foreach ($rentabilidad as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['razon_social']) ?></td>
                <td><?= htmlspecialchars($r['ruc']) ?></td>
                <td>S/ <?= number_format((float) $r['total_facturado'], 2) ?></td>
                <td>S/ <?= number_format((float) $r['total_cobrado'], 2) ?></td>
                <td>S/ <?= number_format((float) $r['total_facturado'] - (float) $r['total_cobrado'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
