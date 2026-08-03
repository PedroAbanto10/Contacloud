<?php
/**
 * app/Models/Agenda.php
 * ---------------------------------------------------------
 * Acceso a datos de `agenda`: vencimientos, reuniones,
 * fiscalizaciones, capacitaciones y recordatorios.
 * ---------------------------------------------------------
 */

namespace App\Models;

use App\Config\Database;

class Agenda
{
    public static function all(): array
    {
        $db = Database::getConnection();
        return $db->query(
            "SELECT a.*, c.razon_social
             FROM agenda a
             LEFT JOIN clientes c ON c.id = a.cliente_id
             ORDER BY a.fecha ASC"
        )->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM agenda WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Próximos vencimientos de Declaraciones (no de la tabla agenda),
     * para mostrarlos junto con los eventos manuales en la misma pantalla
     * — así se cumple la idea de "toda la información conectada" del
     * proyecto, sin duplicar datos entre Declaraciones y Agenda.
     */
    public static function proximosVencimientos(int $limite = 8): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "SELECT d.fecha_vencimiento AS fecha, d.tipo, c.razon_social
             FROM declaraciones d
             INNER JOIN clientes c ON c.id = d.cliente_id
             WHERE d.estado NOT IN ('Presentado')
             ORDER BY d.fecha_vencimiento ASC
             LIMIT :limite"
        );
        $stmt->bindValue(':limite', $limite, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO agenda (titulo, tipo, fecha, cliente_id, descripcion, estado)
             VALUES (:titulo, :tipo, :fecha, :cliente_id, :descripcion, :estado)'
        );
        $stmt->execute(self::bind($data));
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'UPDATE agenda SET titulo = :titulo, tipo = :tipo, fecha = :fecha,
                cliente_id = :cliente_id, descripcion = :descripcion, estado = :estado
             WHERE id = :id'
        );
        $params = self::bind($data);
        $params['id'] = $id;
        $stmt->execute($params);
    }

    public static function delete(int $id): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM agenda WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    private static function bind(array $data): array
    {
        return [
            'titulo'      => $data['titulo'],
            'tipo'        => $data['tipo'],
            'fecha'       => $data['fecha'],
            'cliente_id'  => !empty($data['cliente_id']) ? (int) $data['cliente_id'] : null,
            'descripcion' => $data['descripcion'] ?: null,
            'estado'      => $data['estado'] ?? 'Pendiente',
        ];
    }
}
