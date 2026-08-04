<?php
/**
 * app/Models/Documento.php
 * ---------------------------------------------------------
 * Acceso a datos de `documentos` (metadatos de cada archivo).
 * El archivo físico vive en storage/uploads/ — este modelo NO
 * toca el disco directamente en las consultas de lectura; el
 * borrado del archivo físico se hace desde el controlador,
 * justo antes de borrar el registro.
 * ---------------------------------------------------------
 */

namespace App\Models;

use App\Config\Database;

class Documento
{
    public const CATEGORIAS = [
        'Compras', 'Ventas', 'Bancos', 'Planillas', 'Contratos',
        'SUNAT', 'SUNAFIL', 'Estados Financieros', 'Otros',
    ];

    /** Extensiones permitidas para subir (whitelist — todo lo demás se rechaza). */
    public const EXTENSIONES_PERMITIDAS = ['pdf', 'xlsx', 'xls', 'docx', 'doc', 'jpg', 'jpeg', 'png', 'zip', 'xml'];

    public const TAMANO_MAXIMO_MB = 10;

    public static function all(): array
    {
        $db = Database::getConnection();
        return $db->query(
            "SELECT d.*, c.razon_social, u.name AS subido_por_nombre
             FROM documentos d
             INNER JOIN clientes c ON c.id = d.cliente_id
             LEFT JOIN users u ON u.id = d.subido_por
             ORDER BY d.created_at DESC"
        )->fetchAll();
    }

    public static function porCliente(int $clienteId): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "SELECT d.*, u.name AS subido_por_nombre
             FROM documentos d
             LEFT JOIN users u ON u.id = d.subido_por
             WHERE d.cliente_id = :cliente_id
             ORDER BY d.created_at DESC"
        );
        $stmt->execute(['cliente_id' => $clienteId]);
        return $stmt->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM documentos WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO documentos (cliente_id, categoria, nombre_original, nombre_archivo, extension, tamano_kb, subido_por)
             VALUES (:cliente_id, :categoria, :nombre_original, :nombre_archivo, :extension, :tamano_kb, :subido_por)'
        );
        $stmt->execute([
            'cliente_id'      => $data['cliente_id'],
            'categoria'       => $data['categoria'],
            'nombre_original' => $data['nombre_original'],
            'nombre_archivo'  => $data['nombre_archivo'],
            'extension'       => $data['extension'],
            'tamano_kb'       => $data['tamano_kb'],
            'subido_por'      => $data['subido_por'],
        ]);
        return (int) $db->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM documentos WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
