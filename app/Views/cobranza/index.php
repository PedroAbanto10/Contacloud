<?php
use App\Helpers\SessionHelper;
use App\Helpers\Csrf;
require BASE_PATH . '/app/Views/layouts/header.php';
$success = SessionHelper::flash('success');
$error   = SessionHelper::flash('error');
$puedeEditar   = SessionHelper::hasRole(['Administrador','Supervisor','Asistente']);
$puedeEliminar = SessionHelper::hasRole(['Administrador','Supervisor']);

$claseEstado = ['Pendiente' => 'estado-pendiente', 'Pagada' => 'estado-ok', 'Vencida' => 'estado-vencido'];
?>

<div class="page-heading">
    <h1>Cobranza</h1>
    <?php if ($puedeEditar): ?>
        <a href="<?= APP_URL ?>/index.php?route=cobranza.create" class="btn-primary">+ Nueva factura</a>
    <?php endif; ?>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="panel">
    <table class="table">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Concepto</th>
                <th>Monto</th>
                <th>Vencimiento</th>
                <th>Estado</th>
                <?php if ($puedeEditar): ?><th>Acciones</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($facturas)): ?>
                <tr><td colspan="6" class="empty-row">Todavía no hay facturas registradas.</td></tr>
            <?php endif; ?>
            <?php foreach ($facturas as $f): ?>
            <tr>
                <td><?= htmlspecialchars($f['razon_social']) ?><br><small><?= htmlspecialchars($f['ruc']) ?></small></td>
                <td><?= htmlspecialchars($f['concepto']) ?></td>
                <td>S/ <?= number_format((float) $f['monto'], 2) ?></td>
                <td><?= htmlspecialchars($f['fecha_vencimiento']) ?></td>
                <td><span class="badge-estado <?= $claseEstado[$f['estado']] ?? '' ?>"><?= htmlspecialchars($f['estado']) ?></span></td>
                <?php if ($puedeEditar): ?>
                <td class="acciones">
                    <?php if ($f['estado'] !== 'Pagada'): ?>
                        <button type="button" class="link-boton" onclick="abrirPago(<?= $f['id'] ?>)">Registrar pago</button>
                    <?php else: ?>
                        <span class="hint-vacio">Pagada <?= htmlspecialchars($f['fecha_pago']) ?></span>
                    <?php endif; ?>
                    <a href="<?= APP_URL ?>/index.php?route=cobranza.edit&id=<?= $f['id'] ?>">Editar</a>
                    <?php if ($puedeEliminar): ?>
                        <a href="<?= APP_URL ?>/index.php?route=cobranza.delete&id=<?= $f['id'] ?>"
                           onclick="return confirm('¿Eliminar esta factura?');">Eliminar</a>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal simple para registrar el pago, sin recargar a otra página -->
<div id="modal-pago" class="modal-fondo" style="display:none;">
    <div class="modal-caja">
        <h2>Registrar pago</h2>
        <form method="POST" action="<?= APP_URL ?>/index.php?route=cobranza.pagar">
            <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>">
            <input type="hidden" name="id" id="pago-id">

            <label for="fecha_pago">Fecha de pago</label>
            <input type="date" id="fecha_pago" name="fecha_pago" value="<?= date('Y-m-d') ?>" required>

            <label for="metodo_pago">Método de pago</label>
            <select id="metodo_pago" name="metodo_pago">
                <option>Transferencia</option>
                <option>Yape</option>
                <option>Plin</option>
                <option>Efectivo</option>
                <option>Depósito</option>
            </select>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Confirmar pago</button>
                <button type="button" class="btn-secondary" onclick="cerrarPago()">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirPago(id) {
    document.getElementById('pago-id').value = id;
    document.getElementById('modal-pago').style.display = 'flex';
}
function cerrarPago() {
    document.getElementById('modal-pago').style.display = 'none';
}
</script>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
