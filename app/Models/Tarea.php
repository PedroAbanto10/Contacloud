<?php
/**
 * app/Models/Tarea.php
 * ---------------------------------------------------------
 * Acceso a datos de `tareas`: control de tareas internas del
 * equipo, cada una puede asignarse a un usuario y, opcionalmente,
 * ligarse a un cliente.
 * ---------------------------------------------------------
 */

namespace App\Models;

use App\Config\Database;

class Tarea
{
    public static function all(): array
    {
        $db = Database::getConnection();
        return $db->query(
            "SELECT t.*, u.name AS asignado_nombre, c.razon_social
             FROM tareas t
             LEFT JOIN users u ON u.id = t.asignado_a
             LEFT JOIN clientes c ON c.id = t.cliente_id
             ORDER BY FIELD(t.estado, 'En proceso','Pendiente','Completada'), t.fecha_limite ASC"
        )->fetchAll();
    }

    /** Tareas cuya fecha límite es hoy y no están completadas — para el KPI del Dashboard. */
    public static function countHoy(): int
    {
        $db = Database::getConnection();
        return (int) $db->query(
            "SELECT COUNT(*) FROM tareas WHERE fecha_limite = CURDATE() AND estado != 'Completada'"
        )->fetchColumn();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM tareas WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO tareas (titulo, descripcion, asignado_a, cliente_id, fecha_limite, prioridad, estado, comentarios)
             VALUES (:titulo, :descripcion, :asignado_a, :cliente_id, :fecha_limite, :prioridad, :estado, :comentarios)'
        );
        $stmt->execute(self::bind($data));
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'UPDATE tareas SET titulo = :titulo, descripcion = :descripcion, asignado_a = :asignado_a,
                cliente_id = :cliente_id, fecha_limite = :fecha_limite, prioridad = :prioridad,
                estado = :estado, comentarios = :comentarios
             WHERE id = :id'
        );
        $params = self::bind($data);
        $params['id'] = $id;
        $stmt->execute($params);
    }

    public static function delete(int $id): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM tareas WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    private static function bind(array $data): array
    {
        return [
            'titulo'       => $data['titulo'],
            'descripcion'  => $data['descripcion'] ?: null,
            'asignado_a'   => !empty($data['asignado_a']) ? (int) $data['asignado_a'] : null,
            'cliente_id'   => !empty($data['cliente_id']) ? (int) $data['cliente_id'] : null,
            'fecha_limite' => $data['fecha_limite'] ?: null,
            'prioridad'    => $data['prioridad'] ?? 'Media',
            'estado'       => $data['estado'] ?? 'Pendiente',
            'comentarios'  => $data['comentarios'] ?: null,
        ];
    }
}
