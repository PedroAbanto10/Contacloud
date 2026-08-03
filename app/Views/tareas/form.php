<?php
use App\Helpers\Csrf;
$isEdit = isset($tarea['id']);
require BASE_PATH . '/app/Views/layouts/header.php';
$prioridades = ['Baja','Media','Alta'];
$estados = ['Pendiente','En proceso','Completada'];
?>

<div class="page-heading">
    <h1><?= $isEdit ? 'Editar tarea' : 'Nueva tarea' ?></h1>
</div>

<div class="panel panel-form">
    <form method="POST" action="<?= APP_URL ?>/index.php?route=<?= $isEdit ? 'tareas.update' : 'tareas.store' ?>">
        <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $tarea['id'] ?>"><?php endif; ?>

        <label for="titulo">Título</label>
        <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($tarea['titulo'] ?? '') ?>" required>

        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($tarea['descripcion'] ?? '') ?></textarea>

        <label for="asignado_a">Asignar a</label>
        <select id="asignado_a" name="asignado_a">
            <option value="">-- Sin asignar --</option>
            <?php foreach ($usuarios as $u): ?>
                <option value="<?= $u['id'] ?>" <?= (isset($tarea) && (int) ($tarea['asignado_a'] ?? 0) === (int) $u['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($u['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="cliente_id">Cliente relacionado (opcional)</label>
        <select id="cliente_id" name="cliente_id">
            <option value="">-- Ninguno --</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= (isset($tarea) && (int) ($tarea['cliente_id'] ?? 0) === (int) $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['razon_social']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="fecha_limite">Fecha límite</label>
        <input type="date" id="fecha_limite" name="fecha_limite" value="<?= htmlspecialchars($tarea['fecha_limite'] ?? '') ?>">

        <label for="prioridad">Prioridad</label>
        <select id="prioridad" name="prioridad">
            <?php foreach ($prioridades as $p): ?>
                <option value="<?= $p ?>" <?= (($tarea['prioridad'] ?? 'Media') === $p) ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
        </select>

        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <?php foreach ($estados as $e): ?>
                <option value="<?= $e ?>" <?= (($tarea['estado'] ?? 'Pendiente') === $e) ? 'selected' : '' ?>><?= $e ?></option>
            <?php endforeach; ?>
        </select>

        <label for="comentarios">Comentarios</label>
        <textarea id="comentarios" name="comentarios" rows="2"><?= htmlspecialchars($tarea['comentarios'] ?? '') ?></textarea>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="<?= APP_URL ?>/index.php?route=tareas" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
