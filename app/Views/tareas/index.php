<?php
use App\Helpers\SessionHelper;
require BASE_PATH . '/app/Views/layouts/header.php';
$success = SessionHelper::flash('success');
$error   = SessionHelper::flash('error');
$puedeEliminar = SessionHelper::hasRole(['Administrador','Supervisor']);

$clasePrioridad = ['Alta' => 'estado-vencido', 'Media' => 'estado-pendiente', 'Baja' => 'estado-ok'];
$claseEstado    = ['Pendiente' => 'estado-pendiente', 'En proceso' => 'estado-proceso', 'Completada' => 'estado-ok'];
?>

<div class="page-heading">
    <h1>Gestión de Tareas</h1>
    <a href="<?= APP_URL ?>/index.php?route=tareas.create" class="btn-primary">+ Nueva tarea</a>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="panel">
    <table class="table">
        <thead>
            <tr>
                <th>Tarea</th>
                <th>Asignado a</th>
                <th>Cliente</th>
                <th>Fecha límite</th>
                <th>Prioridad</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tareas)): ?>
                <tr><td colspan="7" class="empty-row">Todavía no hay tareas registradas.</td></tr>
            <?php endif; ?>
            <?php foreach ($tareas as $t): ?>
            <tr>
                <td><?= htmlspecialchars($t['titulo']) ?></td>
                <td><?= htmlspecialchars($t['asignado_nombre'] ?? '—') ?></td>
                <td><?= htmlspecialchars($t['razon_social'] ?? '—') ?></td>
                <td><?= htmlspecialchars($t['fecha_limite'] ?? '—') ?></td>
                <td><span class="badge-estado <?= $clasePrioridad[$t['prioridad']] ?? '' ?>"><?= htmlspecialchars($t['prioridad']) ?></span></td>
                <td><span class="badge-estado <?= $claseEstado[$t['estado']] ?? '' ?>"><?= htmlspecialchars($t['estado']) ?></span></td>
                <td class="acciones">
                    <a href="<?= APP_URL ?>/index.php?route=tareas.edit&id=<?= $t['id'] ?>">Editar</a>
                    <?php if ($puedeEliminar): ?>
                        <a href="<?= APP_URL ?>/index.php?route=tareas.delete&id=<?= $t['id'] ?>"
                           onclick="return confirm('¿Eliminar esta tarea?');">Eliminar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
