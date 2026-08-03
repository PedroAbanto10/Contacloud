<?php
use App\Helpers\SessionHelper;
require BASE_PATH . '/app/Views/layouts/header.php';
$success = SessionHelper::flash('success');
$error   = SessionHelper::flash('error');
$puedeEditar   = SessionHelper::hasRole(['Administrador','Supervisor','Asistente']);
$puedeEliminar = SessionHelper::hasRole(['Administrador','Supervisor']);
?>

<div class="page-heading">
    <h1>Agenda Tributaria</h1>
    <?php if ($puedeEditar): ?>
        <a href="<?= APP_URL ?>/index.php?route=agenda.create" class="btn-primary">+ Nuevo evento</a>
    <?php endif; ?>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<?php if (!empty($vencimientos)): ?>
<div class="panel" style="margin-bottom:20px;">
    <h2>Próximos vencimientos (desde Declaraciones)</h2>
    <p style="margin-bottom:14px;">Se muestran automáticamente aquí — no se duplican, se administran desde el módulo Declaraciones.</p>
    <table class="table">
        <thead><tr><th>Fecha</th><th>Cliente</th><th>Tipo</th></tr></thead>
        <tbody>
            <?php foreach ($vencimientos as $v): ?>
            <tr>
                <td><?= htmlspecialchars($v['fecha']) ?></td>
                <td><?= htmlspecialchars($v['razon_social']) ?></td>
                <td><?= htmlspecialchars($v['tipo']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<div class="panel">
    <h2>Eventos de la agenda</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Título</th>
                <th>Tipo</th>
                <th>Cliente</th>
                <th>Estado</th>
                <?php if ($puedeEditar): ?><th>Acciones</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($eventos)): ?>
                <tr><td colspan="6" class="empty-row">Todavía no hay eventos registrados.</td></tr>
            <?php endif; ?>
            <?php foreach ($eventos as $e): ?>
            <tr>
                <td><?= htmlspecialchars($e['fecha']) ?></td>
                <td><?= htmlspecialchars($e['titulo']) ?></td>
                <td><?= htmlspecialchars($e['tipo']) ?></td>
                <td><?= htmlspecialchars($e['razon_social'] ?? '—') ?></td>
                <td><?= htmlspecialchars($e['estado']) ?></td>
                <?php if ($puedeEditar): ?>
                <td class="acciones">
                    <a href="<?= APP_URL ?>/index.php?route=agenda.edit&id=<?= $e['id'] ?>">Editar</a>
                    <?php if ($puedeEliminar): ?>
                        <a href="<?= APP_URL ?>/index.php?route=agenda.delete&id=<?= $e['id'] ?>"
                           onclick="return confirm('¿Eliminar este evento?');">Eliminar</a>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
