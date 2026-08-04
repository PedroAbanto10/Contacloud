<?php
use App\Helpers\Csrf;
$isEdit = isset($factura['id']);
require BASE_PATH . '/app/Views/layouts/header.php';
?>

<div class="page-heading">
    <h1><?= $isEdit ? 'Editar factura' : 'Nueva factura' ?></h1>
</div>

<div class="panel panel-form">
    <form method="POST" action="<?= APP_URL ?>/index.php?route=<?= $isEdit ? 'cobranza.update' : 'cobranza.store' ?>">
        <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $factura['id'] ?>"><?php endif; ?>

        <label for="cliente_id">Cliente</label>
        <select id="cliente_id" name="cliente_id" required>
            <option value="">-- Selecciona --</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (isset($factura) && (int) $factura['cliente_id'] === (int) $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['razon_social']) ?> (<?= htmlspecialchars($c['ruc']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (empty($clientes)): ?>
            <p class="hint-vacio">No hay clientes activos todavía. <a href="<?= APP_URL ?>/index.php?route=clientes.create">Registra uno primero</a>.</p>
        <?php endif; ?>

        <label for="concepto">Concepto</label>
        <input type="text" id="concepto" name="concepto" placeholder="Ej. Honorarios contables - Julio 2026"
               value="<?= htmlspecialchars($factura['concepto'] ?? '') ?>" required>

        <label for="monto">Monto (S/)</label>
        <input type="number" step="0.01" id="monto" name="monto" value="<?= htmlspecialchars($factura['monto'] ?? '') ?>" required>

        <label for="fecha_emision">Fecha de emisión</label>
        <input type="date" id="fecha_emision" name="fecha_emision" value="<?= htmlspecialchars($factura['fecha_emision'] ?? date('Y-m-d')) ?>" required>

        <label for="fecha_vencimiento">Fecha de vencimiento</label>
        <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" value="<?= htmlspecialchars($factura['fecha_vencimiento'] ?? '') ?>" required>

        <label for="observaciones">Observaciones</label>
        <textarea id="observaciones" name="observaciones" rows="3"><?= htmlspecialchars($factura['observaciones'] ?? '') ?></textarea>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="<?= APP_URL ?>/index.php?route=cobranza" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
