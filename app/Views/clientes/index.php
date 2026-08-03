<?php
use App\Helpers\SessionHelper;
require BASE_PATH . '/app/Views/layouts/header.php';
$success = SessionHelper::flash('success');
$error   = SessionHelper::flash('error');
$puedeEditar   = SessionHelper::hasRole(['Administrador','Supervisor','Asistente']);
$puedeEliminar = SessionHelper::hasRole(['Administrador','Supervisor']);
?>

<div class="page-heading">
    <h1>Clientes</h1>
    <?php if ($puedeEditar): ?>
        <a href="<?= APP_URL ?>/index.php?route=clientes.create" class="btn-primary">+ Nuevo cliente</a>
    <?php endif; ?>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="panel">
    <table class="table">
        <thead>
            <tr>
                <th>RUC</th>
                <th>Razón social</th>
                <th>Régimen</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <?php if ($puedeEditar): ?><th>Acciones</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($clientes)): ?>
                <tr><td colspan="6" class="empty-row">Todavía no hay clientes registrados.</td></tr>
            <?php endif; ?>
            <?php foreach ($clientes as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['ruc']) ?></td>
                <td><?= htmlspecialchars($c['razon_social']) ?></td>
                <td><?= htmlspecialchars($c['regimen']) ?></td>
                <td><?= htmlspecialchars($c['telefono'] ?? '—') ?></td>
                <td><?= $c['estado'] ? 'Activo' : 'Inactivo' ?></td>
                <?php if ($puedeEditar): ?>
                <td class="acciones">
                    <a href="<?= APP_URL ?>/index.php?route=clientes.edit&id=<?= $c['id'] ?>">Editar</a>
                    <?php if ($puedeEliminar): ?>
                        <a href="<?= APP_URL ?>/index.php?route=clientes.delete&id=<?= $c['id'] ?>"
                           onclick="return confirm('¿Eliminar este cliente? También se eliminarán sus declaraciones asociadas.');">Eliminar</a>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
