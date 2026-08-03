<?php
/**
 * app/Views/layouts/sidebar.php
 * ---------------------------------------------------------
 * Menú lateral. Ya muestra la estructura completa de módulos
 * planeados (Clientes, Declaraciones, etc.) aunque en Fase 1
 * la mayoría aparecen deshabilitados ("Próx.") porque todavía
 * no existen — así el usuario ve desde ya hacia dónde va el
 * sistema, sin poder entrar a algo que no está construido.
 * ---------------------------------------------------------
 */
$role = $currentUser['role'] ?? null;
?>
<aside class="sidebar">
    <div class="sidebar-logo">Conta<span>Cloud</span>Perú</div>

    <nav class="sidebar-nav">
        <a href="<?= APP_URL ?>/index.php?route=dashboard" class="nav-item">Dashboard</a>

        <a href="<?= APP_URL ?>/index.php?route=clientes" class="nav-item">Clientes</a>
        <a href="<?= APP_URL ?>/index.php?route=declaraciones" class="nav-item">Declaraciones</a>
        <a href="<?= APP_URL ?>/index.php?route=agenda" class="nav-item">Agenda</a>
        <a href="<?= APP_URL ?>/index.php?route=tareas" class="nav-item">Tareas</a>

        <a href="#" class="nav-item disabled" title="Disponible en una próxima fase">Contabilidad <span class="badge">Próx.</span></a>
        <a href="#" class="nav-item disabled" title="Disponible en una próxima fase">Planillas <span class="badge">Próx.</span></a>
        <a href="#" class="nav-item disabled" title="Disponible en una próxima fase">Cobranza <span class="badge">Próx.</span></a>
        <a href="#" class="nav-item disabled" title="Disponible en una próxima fase">Documentos <span class="badge">Próx.</span></a>
        <a href="#" class="nav-item disabled" title="Disponible en una próxima fase">Reportes <span class="badge">Próx.</span></a>

        <?php if (in_array($role, ['Administrador', 'Supervisor'], true)): ?>
            <div class="nav-section">Configuración</div>
            <a href="<?= APP_URL ?>/index.php?route=users" class="nav-item">Usuarios</a>
        <?php endif; ?>
    </nav>
</aside>
