<?php
/**
 * app/Models/Factura.php
 * ---------------------------------------------------------
 * Acceso a datos de `facturas` (módulo Cobranza). Cada fila es
 * un honorario facturado a un cliente, con su estado de pago.
 * ---------------------------------------------------------
 */

namespace App\Models;

use App\Config\Database;

class Factura
{
    /**
     * Antes de listar, "vence" automáticamente las facturas cuya fecha
     * de vencimiento ya pasó y siguen Pendientes — así el estado no
     * depende de que alguien lo cambie a mano todos los días.
     */
    public static function actualizarVencidas(): void
    {
        $db = Database::getConnection();
        $db->exec(
            "UPDATE facturas SET estado = 'Vencida'
             WHERE estado = 'Pendiente' AND fecha_vencimiento < CURDATE()"
        );
    }

    public static function all(): array
    {
        self::actualizarVencidas();
        $db = Database::getConnection();
        return $db->query(
            "SELECT f.*, c.razon_social, c.ruc
             FROM facturas f
             INNER JOIN clientes c ON c.id = f.cliente_id
             ORDER BY FIELD(f.estado, 'Vencida','Pendiente','Pagada'), f.fecha_vencimiento ASC"
        )->fetchAll();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'SELECT f.*, c.razon_social, c.ruc FROM facturas f
             INNER JOIN clientes c ON c.id = f.cliente_id
             WHERE f.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO facturas (cliente_id, concepto, monto, fecha_emision, fecha_vencimiento, estado, observaciones)
             VALUES (:cliente_id, :concepto, :monto, :fecha_emision, :fecha_vencimiento, :estado, :observaciones)'
        );
        $stmt->execute([
            'cliente_id'        => (int) $data['cliente_id'],
            'concepto'          => $data['concepto'],
            'monto'             => $data['monto'],
            'fecha_emision'     => $data['fecha_emision'],
            'fecha_vencimiento' => $data['fecha_vencimiento'],
            'estado'            => 'Pendiente',
            'observaciones'     => $data['observaciones'] ?: null,
        ]);
        return (int) $db->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'UPDATE facturas SET cliente_id = :cliente_id, concepto = :concepto, monto = :monto,
                fecha_emision = :fecha_emision, fecha_vencimiento = :fecha_vencimiento,
                observaciones = :observaciones
             WHERE id = :id'
        );
        $stmt->execute([
            'cliente_id'        => (int) $data['cliente_id'],
            'concepto'          => $data['concepto'],
            'monto'             => $data['monto'],
            'fecha_emision'     => $data['fecha_emision'],
            'fecha_vencimiento' => $data['fecha_vencimiento'],
            'observaciones'     => $data['observaciones'] ?: null,
            'id'                => $id,
        ]);
    }

    /** Marca una factura como pagada (acción específica, no un update genérico). */
    public static function marcarPagada(int $id, string $fechaPago, string $metodoPago): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            "UPDATE facturas SET estado = 'Pagada', fecha_pago = :fecha_pago, metodo_pago = :metodo_pago
             WHERE id = :id"
        );
        $stmt->execute([
            'fecha_pago'  => $fechaPago,
            'metodo_pago' => $metodoPago,
            'id'          => $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM facturas WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    /** KPI Dashboard: suma de lo efectivamente cobrado este mes calendario. */
    public static function sumCobranzaMes(): float
    {
        $db = Database::getConnection();
        $stmt = $db->query(
            "SELECT COALESCE(SUM(monto),0) FROM facturas
             WHERE estado = 'Pagada' AND MONTH(fecha_pago) = MONTH(CURDATE()) AND YEAR(fecha_pago) = YEAR(CURDATE())"
        );
        return (float) $stmt->fetchColumn();
    }

    /** KPI Dashboard: total todavía por cobrar (pendiente + vencida). */
    public static function sumHonorariosPendientes(): float
    {
        self::actualizarVencidas();
        $db = Database::getConnection();
        $stmt = $db->query("SELECT COALESCE(SUM(monto),0) FROM facturas WHERE estado IN ('Pendiente','Vencida')");
        return (float) $stmt->fetchColumn();
    }

    /** Para el Reporte de rentabilidad: total facturado y cobrado por cliente. */
    public static function totalesPorCliente(): array
    {
        $db = Database::getConnection();
        return $db->query(
            "SELECT c.razon_social, c.ruc,
                    COALESCE(SUM(f.monto),0) AS total_facturado,
                    COALESCE(SUM(CASE WHEN f.estado = 'Pagada' THEN f.monto ELSE 0 END),0) AS total_cobrado
             FROM clientes c
             LEFT JOIN facturas f ON f.cliente_id = c.id
             GROUP BY c.id, c.razon_social, c.ruc
             ORDER BY total_facturado DESC"
        )->fetchAll();
    }
}
