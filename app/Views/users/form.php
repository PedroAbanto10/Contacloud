<?php
/**
 * app/Views/users/form.php
 * ---------------------------------------------------------
 * Formulario de Crear/Editar usuario (comparte la misma vista).
 * Variables recibidas desde UserController::create()/edit():
 *   $user   -> null si es "crear", array del usuario si es "editar"
 *   $roles  -> lista de roles para el <select>
 *   $error  -> (opcional) mensaje de error, ej. usuario/correo duplicado
 *   $values -> (opcional) datos ya escritos por el usuario, para no
 *              perderlos si el guardado falló (ver UserController)
 * ---------------------------------------------------------
 */
use App\Helpers\Csrf;

$isEdit = isset($user) && $user !== null;

// Si venimos de un error de guardado, usamos lo que la persona ya había
// escrito ($values); si no, usamos los datos del usuario a editar ($user).
$campos = $values ?? $user ?? [];
?>
<?php require BASE_PATH . '/app/Views/layouts/header.php'; ?>

<div class="page-heading">
    <h1><?= $isEdit ? 'Editar usuario' : 'Nuevo usuario' ?></h1>
</div>

<div class="panel panel-form">

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= APP_URL ?>/index.php?route=<?= $isEdit ? 'users.update' : 'users.store' ?>">
        <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $user['id'] ?>"><?php endif; ?>

        <label for="name">Nombre completo</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($campos['name'] ?? '') ?>" required>

        <label for="username">Usuario</label>
        <input type="text" id="username" name="username" value="<?= htmlspecialchars($campos['username'] ?? '') ?>" required>

        <label for="email">Correo</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($campos['email'] ?? '') ?>" required>

        <label for="role_id">Rol</label>
        <select id="role_id" name="role_id" required>
            <?php foreach ($roles as $r): ?>
                <option value="<?= $r['id'] ?>" <?= (isset($campos['role_id']) && (int) $campos['role_id'] === (int) $r['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="password">
            Contraseña <?= $isEdit ? '(dejar vacío para no cambiarla)' : '' ?>
        </label>
        <input type="password" id="password" name="password" <?= $isEdit ? '' : 'required' ?>>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Guardar</button>
            <a href="<?= APP_URL ?>/index.php?route=users" class="btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
