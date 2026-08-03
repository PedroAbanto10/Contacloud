<?php
use App\Helpers\SessionHelper;
require BASE_PATH . '/app/Views/layouts/header.php';
$success = SessionHelper::flash('success');
$error   = SessionHelper::flash('error');
$puedeEditar   = SessionHelper::hasRole(['Administrador','Supervisor','Asistente']);
$puedeEliminar = SessionHelper::hasRole(['Administrador','Supervisor']);

$claseEstado = [
    'Pendiente'   => 'estado-pendiente',
    'En proceso'  => 'estado-proceso',
    'Presentado'  => 'estado-ok',
    'Observado'   => 'estado-alerta',
    'Vencido'     => 'estado-vencido',
];
?>

<div class="page-heading">
    <h1>Declaraciones</h1>
    <?php if ($puedeEditar): ?>
        <a href="<?= APP_URL ?>/index.php?route=declaraciones.create" class="btn-primary">+ Nueva declaración</a>
    <?php endif; ?>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="panel">
    <table class="table">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Tipo</th>
                <th>Periodo</th>
                <th>Vencimiento</th>
                <th>Responsable</th>
                <th>Estado</th>
                <?php if ($puedeEditar): ?><th>Acciones</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($declaraciones)): ?>
                <tr><td colspan="7" class="empty-row">Todavía no hay declaraciones registradas.</td></tr>
            <?php endif; ?>
            <?php foreach ($declaraciones as $d): ?>
            <?php
                $vencida = ($d['fecha_vencimiento'] < date('Y-m-d')) && $d['estado'] !== 'Presentado';
                $clase = $claseEstado[$d['estado']] ?? 'estado-pendiente';
            ?>
            <tr>
                <td><?= htmlspecialchars($d['razon_social']) ?><br><small><?= htmlspecialchars($d['ruc']) ?></small></td>
                <td><?= htmlspecialchars($d['tipo']) ?></td>
                <td><?= htmlspecialchars($d['periodo']) ?></td>
                <td><?= htmlspecialchars($d['fecha_vencimiento']) ?> <?= $vencida ? '<span class="badge-mini rojo">vencida</span>' : '' ?></td>
                <td><?= htmlspecialchars($d['responsable_nombre'] ?? '—') ?></td>
                <td><span class="badge-estado <?= $clase ?>"><?= htmlspecialchars($d['estado']) ?></span></td>
                <?php if ($puedeEditar): ?>
                <td class="acciones">
                    <a href="<?= APP_URL ?>/index.php?route=declaraciones.edit&id=<?= $d['id'] ?>">Editar</a>
                    <?php if ($puedeEliminar): ?>
                        <a href="<?= APP_URL ?>/index.php?route=declaraciones.delete&id=<?= $d['id'] ?>"
                           onclick="return confirm('¿Eliminar esta declaración?');">Eliminar</a>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
