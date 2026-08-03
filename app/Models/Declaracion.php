<?php
/**
 * app/Models/Declaracion.php
 * ---------------------------------------------------------
 * Acceso a datos de `declaraciones`. Cada fila representa una
 * obligación tributaria de un cliente en un periodo (PDT 621,
 * PLAME, Renta Anual, etc.)
 * ---------------------------------------------------------
 */

namespace App\Models;

use App\Config\Database;

class Declaracion
{
    /** Lista completa, con el nombre del cliente y del responsable ya incluidos (JOIN). */
    public static function all(): array
    {
        $db = Database::getConnection();
        return $db->query(
            "SELECT d.*, c.razon_social, c.ruc, u.name AS responsable_nombre
             FROM declaraciones d
             INNER JOIN clientes c ON c.id = d.cliente_id
             LEFT JOIN users u ON u.id = d.responsable_id
             ORDER BY d.fecha_vencimiento ASC"
        )->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'SELECT d.*, c.razon_social, c.ruc
             FROM declaraciones d
             INNER JOIN clientes c ON c.id = d.cliente_id
             WHERE d.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO declaraciones (cliente_id, tipo, periodo, fecha_vencimiento, estado, responsable_id, observaciones)
             VALUES (:cliente_id, :tipo, :periodo, :fecha_vencimiento, :estado, :responsable_id, :observaciones)'
        );
        $stmt->execute(self::bind($data));
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'UPDATE declaraciones SET
                cliente_id = :cliente_id, tipo = :tipo, periodo = :periodo,
                fecha_vencimiento = :fecha_vencimiento, estado = :estado,
                responsable_id = :responsable_id, observaciones = :observaciones
             WHERE id = :id'
        );
        $params = self::bind($data);
        $params['id'] = $id;
        $stmt->execute($params);
    }

    public static function delete(int $id): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM declaraciones WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    /** Para el KPI del Dashboard: cuántas declaraciones siguen pendientes/en proceso. */
    public static function countPendientes(): int
    {
        $db = Database::getConnection();
        return (int) $db->query("SELECT COUNT(*) FROM declaraciones WHERE estado IN ('Pendiente','En proceso')")->fetchColumn();
    }

    /** Para el KPI del Dashboard: vencidas de verdad (fecha ya pasó y no se presentó). */
    public static function countVencidas(): int
    {
        $db = Database::getConnection();
        return (int) $db->query(
            "SELECT COUNT(*) FROM declaraciones
             WHERE fecha_vencimiento < CURDATE() AND estado NOT IN ('Presentado')"
        )->fetchColumn();
    }

    private static function bind(array $data): array
    {
        return [
            'cliente_id'        => (int) $data['cliente_id'],
            'tipo'              => $data['tipo'],
            'periodo'           => $data['periodo'],
            'fecha_vencimiento' => $data['fecha_vencimiento'],
            'estado'            => $data['estado'] ?? 'Pendiente',
            'responsable_id'    => !empty($data['responsable_id']) ? (int) $data['responsable_id'] : null,
            'observaciones'     => $data['observaciones'] ?: null,
        ];
    }
}
