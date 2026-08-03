<?php
/**
 * app/Views/auth/login.php
 * ---------------------------------------------------------
 * Pantalla de login. Es standalone (no usa el layout con
 * sidebar/topbar) porque un usuario que no ha ingresado
 * todavía no tiene menú que mostrar.
 * Variables recibidas desde AuthController::showLoginForm(): $error
 * ---------------------------------------------------------
 */
use App\Helpers\Csrf;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body class="login-body">

    <div class="login-card">
        <div class="login-logo">Conta<span>Cloud</span>Perú</div>
        <p class="login-subtitle">Sistema de gestión para tu estudio contable</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= APP_URL ?>/index.php?route=login.store">
            <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>">

            <label for="username">Usuario</label>
            <input type="text" id="username" name="username" required autofocus>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn-primary btn-block">Ingresar</button>
        </form>
    </div>

</body>
</html>
