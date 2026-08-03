<?php
/**
 * app/Views/users/index.php
 * ---------------------------------------------------------
 * Listado de usuarios del sistema. Variable recibida desde
 * UserController::index(): $users (array de usuarios).
 * ---------------------------------------------------------
 */
use App\Helpers\SessionHelper;
require BASE_PATH . '/app/Views/layouts/header.php';

$success = SessionHelper::flash('success');
$error   = SessionHelper::flash('error');
?>

<div class="page-heading">
    <h1>Usuarios</h1>
    <?php if (SessionHelper::hasRole(['Administrador'])): ?>
        <a href="<?= APP_URL ?>/index.php?route=users.create" class="btn-primary">+ Nuevo usuario</a>
    <?php endif; ?>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="panel">
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
                <?php if (SessionHelper::hasRole(['Administrador'])): ?><th>Acciones</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="6" class="empty-row">Todavía no hay usuarios registrados.</td></tr>
            <?php endif; ?>

            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><span class="badge-role"><?= htmlspecialchars($u['role']) ?></span></td>
                <td><?= $u['status'] ? 'Activo' : 'Inactivo' ?></td>
                <?php if (SessionHelper::hasRole(['Administrador'])): ?>
                <td class="acciones">
                    <a href="<?= APP_URL ?>/index.php?route=users.edit&id=<?= $u['id'] ?>">Editar</a>
                    <a href="<?= APP_URL ?>/index.php?route=users.delete&id=<?= $u['id'] ?>"
                       onclick="return confirm('¿Eliminar este usuario? Esta acción no se puede deshacer.');">Eliminar</a>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
