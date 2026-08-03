<?php
use App\Helpers\Csrf;
$isEdit = isset($evento['id']);
require BASE_PATH . '/app/Views/layouts/header.php';
$tipos = ['Vencimiento','Reunión','Fiscalización','Capacitación','Recordatorio','Otro'];
$estados = ['Pendiente','Realizado','Cancelado'];
?>

<div class="page-heading">
    <h1><?= $isEdit ? 'Editar evento' : 'Nuevo evento de agenda' ?></h1>
</div>

<div class="panel panel-form">
    <form method="POST" action="<?= APP_URL ?>/index.php?route=<?= $isEdit ? 'agenda.update' : 'agenda.store' ?>">
        <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $evento['id'] ?>"><?php endif; ?>

        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($evento['titulo'] ?? '') ?>" required>

        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo" required>
            <?php foreach ($tipos as $t): ?>
                <option value="<?= $t ?>" <?= (($evento['tipo'] ?? '') === $t) ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>

        <label for="fecha">Fecha</label>
        <input type="date" id="fecha" name="fecha" value="<?= htmlspecialchars($evento['fecha'] ?? '') ?>" required>

        <label for="cliente_id">Cliente (opcional)</label>
        <select id="cliente_id" name="cliente_id">
            <option value="">-- Ninguno --</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (isset($evento) && (int) ($evento['cliente_id'] ?? 0) === (int) $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['razon_social']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($evento['descripcion'] ?? '') ?></textarea>

        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <?php foreach ($estados as $e): ?>
                <option value="<?= $e ?>" <?= (($evento['estado'] ?? 'Pendiente') === $e) ? 'selected' : '' ?>><?= $e ?></option>
            <?php endforeach; ?>
        </select>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="<?= APP_URL ?>/index.php?route=agenda" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
