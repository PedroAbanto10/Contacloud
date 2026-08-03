<?php
/**
 * app/Models/User.php
 * ---------------------------------------------------------
 * Toda la lógica de acceso a datos de la tabla `users`.
 * Los controladores nunca escriben SQL directamente: siempre
 * pasan por este modelo. Usa siempre consultas preparadas
 * (parámetros con :nombre) para evitar inyección SQL.
 * ---------------------------------------------------------
 */

namespace App\Models;

use App\Config\Database;

class User
{
    /** Busca un usuario activo por su username (para el login). */
    public static function findByUsername(string $username): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'SELECT u.*, r.name AS role
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             WHERE u.username = :username AND u.status = 1'
        );
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'SELECT u.*, r.name AS role
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             WHERE u.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    /** Lista todos los usuarios, para el módulo de Usuarios. */
    public static function all(): array
    {
        $db = Database::getConnection();
        $stmt = $db->query(
            'SELECT u.id, u.name, u.username, u.email, u.status, u.role_id, r.name AS role
             FROM users u
             INNER JOIN roles r ON r.id = u.role_id
             ORDER BY u.name ASC'
        );
        return $stmt->fetchAll();
    }

    public static function create(array $data): int
    {
        $db = Database::getConnection();
        $stmt = $db->prepare(
            'INSERT INTO users (name, username, email, password, role_id, status)
             VALUES (:name, :username, :email, :password, :role_id, 1)'
        );

        try {
            $stmt->execute([
                'name'     => $data['name'],
                'username' => $data['username'],
                'email'    => $data['email'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role_id'  => $data['role_id'],
            ]);
        } catch (\PDOException $e) {
            // Código 23000 = violación de restricción UNIQUE (username o email repetido).
            // Se traduce a un mensaje entendible en vez de dejar pasar el error crudo de MySQL.
            if ($e->getCode() === '23000') {
                throw new \RuntimeException('Ese nombre de usuario o correo ya está en uso. Elige otro.');
            }
            throw $e; // cualquier otro error sí debe seguir siendo visible/registrado
        }

        return (int) $db->lastInsertId();
    }

    /** Actualiza un usuario. La contraseña solo se cambia si se envía una nueva. */
    public static function update(int $id, array $data): void
    {
        $db = Database::getConnection();

        try {
            if (!empty($data['password'])) {
                $stmt = $db->prepare(
                    'UPDATE users
                     SET name = :name, username = :username, email = :email,
                         role_id = :role_id, password = :password
                     WHERE id = :id'
                );
                $stmt->execute([
                    'name'     => $data['name'],
                    'username' => $data['username'],
                    'email'    => $data['email'],
                    'role_id'  => $data['role_id'],
                    'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                    'id'       => $id,
                ]);
            } else {
                $stmt = $db->prepare(
                    'UPDATE users
                     SET name = :name, username = :username, email = :email, role_id = :role_id
                     WHERE id = :id'
                );
                $stmt->execute([
                    'name'     => $data['name'],
                    'username' => $data['username'],
                    'email'    => $data['email'],
                    'role_id'  => $data['role_id'],
                    'id'       => $id,
                ]);
            }
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                throw new \RuntimeException('Ese nombre de usuario o correo ya está en uso. Elige otro.');
            }
            throw $e;
        }
    }

    public static function delete(int $id): void
    {
        $db = Database::getConnection();
        $stmt = $db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
