<?php
use App\Helpers\Csrf;
$isEdit = isset($cliente['id']);
require BASE_PATH . '/app/Views/layouts/header.php';
$regimenes = ['Nuevo RUS', 'Régimen Especial', 'Régimen MYPE Tributario', 'Régimen General'];
?>

<div class="page-heading">
    <h1><?= $isEdit ? 'Editar cliente' : 'Nuevo cliente' ?></h1>
</div>

<div class="panel panel-form">
    <?php if (!empty($error)): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <form method="POST" action="<?= APP_URL ?>/index.php?route=<?= $isEdit ? 'clientes.update' : 'clientes.store' ?>">
        <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $cliente['id'] ?>"><?php endif; ?>

        <label for="ruc">RUC</label>
        <input type="text" id="ruc" name="ruc" maxlength="11" value="<?= htmlspecialchars($cliente['ruc'] ?? '') ?>" required>

        <label for="razon_social">Razón social</label>
        <input type="text" id="razon_social" name="razon_social" value="<?= htmlspecialchars($cliente['razon_social'] ?? '') ?>" required>

        <label for="nombre_comercial">Nombre comercial</label>
        <input type="text" id="nombre_comercial" name="nombre_comercial" value="<?= htmlspecialchars($cliente['nombre_comercial'] ?? '') ?>">

        <label for="regimen">Régimen tributario</label>
        <select id="regimen" name="regimen" required>
            <?php foreach ($regimenes as $r): ?>
                <option value="<?= $r ?>" <?= (($cliente['regimen'] ?? '') === $r) ? 'selected' : '' ?>><?= $r ?></option>
            <?php endforeach; ?>
        </select>

        <label for="representante_legal">Representante legal</label>
        <input type="text" id="representante_legal" name="representante_legal" value="<?= htmlspecialchars($cliente['representante_legal'] ?? '') ?>">

        <label for="telefono">Teléfono</label>
        <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars($cliente['telefono'] ?? '') ?>">

        <label for="correo">Correo</label>
        <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($cliente['correo'] ?? '') ?>">

        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($cliente['direccion'] ?? '') ?>">

        <label for="honorarios">Honorarios mensuales (S/)</label>
        <input type="number" step="0.01" id="honorarios" name="honorarios" value="<?= htmlspecialchars($cliente['honorarios'] ?? '') ?>">

        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <option value="1" <?= (($cliente['estado'] ?? 1) == 1) ? 'selected' : '' ?>>Activo</option>
            <option value="0" <?= (($cliente['estado'] ?? 1) == 0) ? 'selected' : '' ?>>Inactivo</option>
        </select>

        <label for="observaciones">Observaciones</label>
        <textarea id="observaciones" name="observaciones" rows="3"><?= htmlspecialchars($cliente['observaciones'] ?? '') ?></textarea>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="<?= APP_URL ?>/index.php?route=clientes" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
