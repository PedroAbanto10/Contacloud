<?php
use App\Helpers\SessionHelper;
use App\Helpers\Csrf;
use App\Models\Documento;
require BASE_PATH . '/app/Views/layouts/header.php';
$success = SessionHelper::flash('success');
$error   = SessionHelper::flash('error');
$puedeSubir    = SessionHelper::hasRole(['Administrador','Supervisor','Asistente']);
$puedeEliminar = SessionHelper::hasRole(['Administrador','Supervisor']);
$clienteId = (int) ($_GET['cliente_id'] ?? 0);
?>

<div class="page-heading">
    <h1>Documentos</h1>
    <?php if ($puedeSubir): ?>
        <button type="button" class="btn-primary" onclick="document.getElementById('modal-subir').style.display='flex'">+ Subir documento</button>
    <?php endif; ?>
</div>

<?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="panel" style="margin-bottom:20px;">
    <form method="GET" action="<?= APP_URL ?>/index.php" class="filtro-inline">
        <input type="hidden" name="route" value="documentos">
        <label for="cliente_id">Filtrar por cliente</label>
        <select id="cliente_id" name="cliente_id" onchange="this.form.submit()">
            <option value="0">-- Todos los clientes --</option>
            <?php foreach ($clientes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $clienteId === (int) $c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['razon_social']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<div class="panel">
    <table class="table">
        <thead>
            <tr>
                <th>Archivo</th>
                <th>Categoría</th>
                <?php if (!$clienteId): ?><th>Cliente</th><?php endif; ?>
                <th>Tamaño</th>
                <th>Subido por</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($documentos)): ?>
                <tr><td colspan="7" class="empty-row">No hay documentos <?= $clienteId ? 'para este cliente' : 'registrados' ?> todavía.</td></tr>
            <?php endif; ?>
            <?php foreach ($documentos as $d): ?>
            <tr>
                <td>📄 <?= htmlspecialchars($d['nombre_original']) ?></td>
                <td><span class="badge-role"><?= htmlspecialchars($d['categoria']) ?></span></td>
                <?php if (!$clienteId): ?><td><?= htmlspecialchars($d['razon_social']) ?></td><?php endif; ?>
                <td><?= number_format($d['tamano_kb']) ?> KB</td>
                <td><?= htmlspecialchars($d['subido_por_nombre'] ?? '—') ?></td>
                <td><?= htmlspecialchars(substr($d['created_at'], 0, 10)) ?></td>
                <td class="acciones">
                    <a href="<?= APP_URL ?>/index.php?route=documentos.download&id=<?= $d['id'] ?>">Descargar</a>
                    <?php if ($puedeEliminar): ?>
                        <a href="<?= APP_URL ?>/index.php?route=documentos.delete&id=<?= $d['id'] ?>"
                           onclick="return confirm('¿Eliminar este documento? Se borrará también el archivo.');">Eliminar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($puedeSubir): ?>
<div id="modal-subir" class="modal-fondo" style="display:none;">
    <div class="modal-caja">
        <h2>Subir documento</h2>
        <form method="POST" action="<?= APP_URL ?>/index.php?route=documentos.upload" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= Csrf::token() ?>">

            <label for="up-cliente">Cliente</label>
            <select id="up-cliente" name="cliente_id" required>
                <option value="">-- Selecciona --</option>
                <?php foreach ($clientes as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['razon_social']) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="up-categoria">Categoría</label>
            <select id="up-categoria" name="categoria">
                <?php foreach (Documento::CATEGORIAS as $cat): ?>
                    <option value="<?= $cat ?>"><?= $cat ?></option>
                <?php endforeach; ?>
            </select>

            <label for="up-archivo">Archivo (máx. <?= Documento::TAMANO_MAXIMO_MB ?> MB)</label>
            <input type="file" id="up-archivo" name="archivo" required>
            <p class="hint-vacio">Permitidos: <?= implode(', ', Documento::EXTENSIONES_PERMITIDAS) ?></p>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Subir</button>
                <button type="button" class="btn-secondary" onclick="document.getElementById('modal-subir').style.display='none'">Cancelar</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require BASE_PATH . '/app/Views/layouts/footer.php'; ?>
