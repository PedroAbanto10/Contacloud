<?php
/**
 * database/seed.php
 * ---------------------------------------------------------
 * Script de un solo uso: crea el usuario Administrador inicial.
 * Se ejecuta UNA VEZ desde la línea de comandos, después de
 * importar schema.sql:
 *
 *     php database/seed.php
 *
 * No se guarda ninguna contraseña "quemada" en el .sql — se
 * genera aquí con password_hash(), usando el mismo algoritmo
 * (bcrypt) que usará el sistema para verificarla al hacer login.
 * ---------------------------------------------------------
 */

require_once __DIR__ . '/../config/config.php';

use App\Config\Database;

$db = Database::getConnection();

$stmt = $db->prepare('SELECT COUNT(*) FROM users WHERE username = :username');
$stmt->execute(['username' => 'admin']);

if ((int) $stmt->fetchColumn() > 0) {
    echo "El usuario 'admin' ya existe. No se creó nada nuevo." . PHP_EOL;
    exit;
}

$stmt = $db->prepare(
    'INSERT INTO users (name, username, email, password, role_id, status)
     VALUES (:name, :username, :email, :password, :role_id, 1)'
);

$stmt->execute([
    'name'     => 'Administrador General',
    'username' => 'admin',
    'email'    => 'admin@contacloudpe.com',
    'password' => password_hash('Admin123!', PASSWORD_DEFAULT),
    'role_id'  => 1, // 1 = Administrador (ver database/schema.sql)
]);

echo "Usuario administrador creado correctamente." . PHP_EOL;
echo "Usuario: admin" . PHP_EOL;
echo "Contraseña: Admin123!" . PHP_EOL;
echo "IMPORTANTE: cambia esta contraseña después de tu primer ingreso." . PHP_EOL;
