<?php
/**
 * app/Controllers/DocumentoController.php
 * ---------------------------------------------------------
 * Subida, descarga y eliminación de documentos por cliente.
 *
 * SEGURIDAD del upload (todas estas validaciones son necesarias,
 * ninguna sobra):
 *  1. Solo extensiones de una whitelist (Documento::EXTENSIONES_PERMITIDAS).
 *  2. Tamaño máximo (Documento::TAMANO_MAXIMO_MB).
 *  3. El archivo se renombra a algo único e impredecible en disco
 *     (nunca se usa el nombre que trae el usuario para guardarlo),
 *     así se evita sobrescritura y "path traversal".
 *  4. Se guarda FUERA de public/ — nadie puede pedirlo por URL directa.
 *  5. La descarga exige sesión iniciada (AuthMiddleware) y verifica
 *     que el documento exista antes de leer el archivo.
 * ---------------------------------------------------------
 */

namespace App\Controllers;

use App\Models\Documento;
use App\Models\Cliente;
use App\Middleware\AuthMiddleware;
use App\Helpers\SessionHelper;
use App\Helpers\Csrf;

class DocumentoController
{
    private const ROLES_VER = ['Administrador', 'Supervisor', 'Asistente', 'Practicante'];
    private const ROLES_SUBIR = ['Administrador', 'Supervisor', 'Asistente'];
    private const ROLES_ELIMINAR = ['Administrador', 'Supervisor'];

    private function carpetaUploads(): string
    {
        return BASE_PATH . '/storage/uploads';
    }

    public function index(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);

        $clienteId = (int) ($_GET['cliente_id'] ?? 0);
        $clientes  = Cliente::activos();
        $documentos = $clienteId > 0 ? Documento::porCliente($clienteId) : Documento::all();

        require BASE_PATH . '/app/Views/documentos/index.php';
    }

    public function upload(): void
    {
        AuthMiddleware::handle(self::ROLES_SUBIR);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=documentos');
            exit;
        }

        $clienteId = (int) ($_POST['cliente_id'] ?? 0);
        $categoria = $_POST['categoria'] ?? 'Otros';

        if (empty($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
            SessionHelper::flash('error', 'No se pudo subir el archivo. Inténtalo de nuevo.');
            header('Location: ' . APP_URL . '/index.php?route=documentos');
            exit;
        }

        $archivo = $_FILES['archivo'];
        $extension = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $tamanoKb = (int) round($archivo['size'] / 1024);

        if (!in_array($extension, Documento::EXTENSIONES_PERMITIDAS, true)) {
            SessionHelper::flash('error', 'Tipo de archivo no permitido. Permitidos: ' . implode(', ', Documento::EXTENSIONES_PERMITIDAS));
            header('Location: ' . APP_URL . '/index.php?route=documentos');
            exit;
        }

        if ($tamanoKb > Documento::TAMANO_MAXIMO_MB * 1024) {
            SessionHelper::flash('error', 'El archivo supera el máximo de ' . Documento::TAMANO_MAXIMO_MB . ' MB.');
            header('Location: ' . APP_URL . '/index.php?route=documentos');
            exit;
        }

        // Nombre único e impredecible para guardar en disco (nunca el nombre original).
        $nombreArchivo = 'doc_' . bin2hex(random_bytes(16)) . '.' . $extension;
        $rutaDestino   = $this->carpetaUploads() . '/' . $nombreArchivo;

        if (!is_dir($this->carpetaUploads())) {
            mkdir($this->carpetaUploads(), 0755, true);
        }

        if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            SessionHelper::flash('error', 'No se pudo guardar el archivo en el servidor.');
            header('Location: ' . APP_URL . '/index.php?route=documentos');
            exit;
        }

        Documento::create([
            'cliente_id'      => $clienteId,
            'categoria'       => $categoria,
            'nombre_original' => basename($archivo['name']),
            'nombre_archivo'  => $nombreArchivo,
            'extension'       => $extension,
            'tamano_kb'       => $tamanoKb,
            'subido_por'      => SessionHelper::user()['id'] ?? null,
        ]);

        SessionHelper::flash('success', 'Documento subido correctamente.');
        header('Location: ' . APP_URL . '/index.php?route=documentos');
        exit;
    }

    /** Entrega el archivo al navegador — es la ÚNICA forma de acceder a él. */
    public function download(): void
    {
        AuthMiddleware::handle(self::ROLES_VER);

        $id = (int) ($_GET['id'] ?? 0);
        $doc = Documento::findById($id);

        if (!$doc) {
            http_response_code(404);
            echo 'Documento no encontrado.';
            exit;
        }

        $ruta = $this->carpetaUploads() . '/' . $doc['nombre_archivo'];

        if (!is_file($ruta)) {
            http_response_code(404);
            echo 'El archivo ya no existe en el servidor.';
            exit;
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $doc['nombre_original'] . '"');
        header('Content-Length: ' . filesize($ruta));
        readfile($ruta);
        exit;
    }

    public function delete(): void
    {
        AuthMiddleware::handle(self::ROLES_ELIMINAR);

        $id = (int) ($_GET['id'] ?? 0);
        $doc = Documento::findById($id);

        if ($doc) {
            $ruta = $this->carpetaUploads() . '/' . $doc['nombre_archivo'];
            if (is_file($ruta)) {
                unlink($ruta);
            }
            Documento::delete($id);
        }

        SessionHelper::flash('success', 'Documento eliminado.');
        header('Location: ' . APP_URL . '/index.php?route=documentos');
        exit;
    }
}
