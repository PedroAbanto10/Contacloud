<?php
use App\Helpers\Csrf;
$isEdit = isset($declaracion['id']);
require BASE_PATH . '/app/Views/layouts/header.php';
$tipos = ['PDT 621','PLAME','PLE','Renta Anual','DAOT','ITAN','ISC','Percepciones','Retenciones','Detracciones'];
$estados = ['Pendiente','En proceso','Presentado','Observado','Vencido'];
?>

<div class="page-heading">
    <h1><?= $isEdit ? 'Editar declaración' : 'Nueva declaración' ?></h1>
</div>

<div class="panel panel-form">
    <form method="POST" action="<?= APP_URL ?>/index.php?route=<?= $isEdit ? 'declaraciones.update' : 'declaraciones.store' ?>">
        <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $declaracion['id'] ?>"><?php endif; ?>

        <label for="cliente_id">Cliente</label>
        <select id="cliente_id" name="cliente_id" required>
            <option value="">-- Selecciona --</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (isset($declaracion) && (int) $declaracion['cliente_id'] === (int) $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['razon_social']) ?> (<?= htmlspecialchars($c['ruc']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (empty($clientes)): ?>
            <p class="hint-vacio">No hay clientes activos todavía. <a href="<?= APP_URL ?>/index.php?route=clientes.create">Registra uno primero</a>.</p>
        <?php endif; ?>

        <label for="tipo">Tipo de declaración</label>
        <select id="tipo" name="tipo" required>
            <?php foreach ($tipos as $t): ?>
                <option value="<?= $t ?>" <?= (($declaracion['tipo'] ?? '') === $t) ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>

        <label for="periodo">Periodo (ej. 2026-07 o 2026)</label>
        <input type="text" id="periodo" name="periodo" value="<?= htmlspecialchars($declaracion['periodo'] ?? '') ?>" required>

        <label for="fecha_vencimiento">Fecha de vencimiento</label>
        <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" value="<?= htmlspecialchars($declaracion['fecha_vencimiento'] ?? '') ?>" required>

        <label for="responsable_id">Responsable</label>
        <select id="responsable_id" name="responsable_id">
            <option value="">-- Sin asignar --</option>
            <?php foreach ($usuarios as $u): ?>
                <option value="<?= $u['id'] ?>" <?= (isset($declaracion) && (int) ($declaracion['responsable_id'] ?? 0) === (int) $u['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($u['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <?php foreach ($estados as $e): ?>
                <option value="<?= $e ?>" <?= (($declaracion['estado'] ?? 'Pendiente') === $e) ? 'selected' : '' ?>><?= $e ?></option>
            <?php endforeach; ?>
        </select>

        <label for="observaciones">Observaciones</label>
        <textarea id="observaciones" name="observaciones" rows="3"><?= htmlspecialchars($declaracion['observaciones'] ?? '') ?></textarea>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="<?= APP_URL ?>/index.php?route=declaraciones" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
