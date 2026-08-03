<?php
/**
 * app/Views/layouts/header.php
 * ---------------------------------------------------------
 * Parte superior compartida por TODAS las pantallas internas
 * (las que tienen sidebar + topbar): dashboard, usuarios, y los
 * módulos que se agreguen en las próximas fases.
 * La pantalla de login NO usa este layout (es una página aparte).
 * ---------------------------------------------------------
 */
use App\Helpers\SessionHelper;
$currentUser = SessionHelper::user();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-shell">

    <?php require BASE_PATH . '/app/Views/layouts/sidebar.php'; ?>

    <div class="main">
        <header class="topbar">
            <div class="topbar-title"><?= APP_NAME ?></div>
            <div class="topbar-user">
                <?php if ($currentUser): ?>
                    <span class="topbar-user-name">
                        <?= htmlspecialchars($currentUser['name']) ?>
                        <small>· <?= htmlspecialchars($currentUser['role']) ?></small>
                    </span>
                    <a href="<?= APP_URL ?>/index.php?route=logout" class="btn-logout">Cerrar sesión</a>
                <?php endif; ?>
            </div>
        </header>

        <main class="content">
