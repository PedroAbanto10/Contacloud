<?php
/**
 * app/Models/Cliente.php
 * ---------------------------------------------------------
 * Acceso a datos de la tabla `clientes`. Es la base de la que
 * dependen Declaraciones, Agenda y Tareas (todas pueden ligarse
 * a un cliente).
 * ---------------------------------------------------------
 */

namespace App\Models;

use App\Config\Database;

class Cliente
{
    public static function all(): array
    {
        $db = Database::getConnection();
        return $db->query('SELECT * FROM clientes ORDER BY razon_social ASC')->fetchAll();
    }

    /** Solo activos, para llenar los <select> de otros módulos (Declaraciones, Agenda, Tareas). */
    public static function activos(): array
    {
        $db = Database::getConnection();
        return $db->query("SELECT id, ruc, razon_social FROM clientes WHERE estado = 1 ORDER BY razon_social ASC")->fetchAll();
    }

    public static function countActivos(): int
    {
        $db = Database::getConnection();
        return (int) $db->query('SELECT COUNT(*) FROM clientes WHERE estado = 1')->fetchColumn();
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('SELECT * FROM clientes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO clientes (ruc, razon_social, nombre_comercial, regimen, representante_legal,
                                    telefono, correo, direccion, honorarios, estado, observaciones)
             VALUES (:ruc, :razon_social, :nombre_comercial, :regimen, :representante_legal,
                     :telefono, :correo, :direccion, :honorarios, :estado, :observaciones)'
        );

        try {
            $stmt->execute(self::bind($data));
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new \RuntimeException('Ya existe un cliente registrado con ese RUC.');
            }
            throw $e;
        }

        return (int) $db->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'UPDATE clientes SET
                ruc = :ruc, razon_social = :razon_social, nombre_comercial = :nombre_comercial,
                regimen = :regimen, representante_legal = :representante_legal, telefono = :telefono,
                correo = :correo, direccion = :direccion, honorarios = :honorarios,
                estado = :estado, observaciones = :observaciones
             WHERE id = :id'
        );

        $params = self::bind($data);
        $params['id'] = $id;

        try {
            $stmt->execute($params);
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new \RuntimeException('Ya existe un cliente registrado con ese RUC.');
            }
            throw $e;
        }
    }

    public static function delete(int $id): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM clientes WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    /** Arma el array de parámetros a partir de $_POST, con valores por defecto seguros. */
    private static function bind(array $data): array
    {
        return [
            'ruc'                 => $data['ruc'],
            'razon_social'        => $data['razon_social'],
            'nombre_comercial'    => $data['nombre_comercial'] ?: null,
            'regimen'             => $data['regimen'],
            'representante_legal' => $data['representante_legal'] ?: null,
            'telefono'            => $data['telefono'] ?: null,
            'correo'              => $data['correo'] ?: null,
            'direccion'           => $data['direccion'] ?: null,
            'honorarios'          => $data['honorarios'] !== '' ? $data['honorarios'] : null,
            'estado'              => $data['estado'] ?? 1,
            'observaciones'       => $data['observaciones'] ?: null,
        ];
    }
}
