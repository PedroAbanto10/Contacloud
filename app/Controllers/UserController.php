<?php
/**
 * app/Controllers/UserController.php
 * ---------------------------------------------------------
 * CRUD del módulo de Usuarios (crear/listar/editar/eliminar).
 * Solo Administrador puede crear, editar o eliminar.
 * Administrador y Supervisor pueden ver el listado.
 * ---------------------------------------------------------
 */

namespace App\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Middleware\AuthMiddleware;
use App\Helpers\SessionHelper;
use App\Helpers\Csrf;

class UserController
{
    public function index(): void
    {
        AuthMiddleware::handle(['Administrador', 'Supervisor']);
        $users = User::all();
        require BASE_PATH . '/app/Views/users/index.php';
    }

    public function create(): void
    {
        AuthMiddleware::handle(['Administrador']);
        $roles = Role::all();
        $user = null; // el formulario usa esta variable para saber si es "crear" o "editar"
        require BASE_PATH . '/app/Views/users/form.php';
    }

    public function store(): void
    {
        AuthMiddleware::handle(['Administrador']);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=users');
            exit;
        }

        try {
            User::create([
                'name'     => trim($_POST['name'] ?? ''),
                'username' => trim($_POST['username'] ?? ''),
                'email'    => trim($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? '',
                'role_id'  => (int) ($_POST['role_id'] ?? 0),
            ]);
        } catch (\RuntimeException $e) {
            // Usuario/correo duplicado: se vuelve a mostrar el mismo formulario,
            // con el error y los datos que ya había escrito (menos la contraseña).
            $error = $e->getMessage();
            $roles = Role::all();
            $user  = null;
            $values = $_POST;
            require BASE_PATH . '/app/Views/users/form.php';
            return;
        }

        SessionHelper::flash('success', 'Usuario creado correctamente.');
        header('Location: ' . APP_URL . '/index.php?route=users');
        exit;
    }

    public function edit(): void
    {
        AuthMiddleware::handle(['Administrador']);

        $id   = (int) ($_GET['id'] ?? 0);
        $user = User::findById($id);
        $roles = Role::all();

        if (!$user) {
            SessionHelper::flash('error', 'Usuario no encontrado.');
            header('Location: ' . APP_URL . '/index.php?route=users');
            exit;
        }

        require BASE_PATH . '/app/Views/users/form.php';
    }

    public function update(): void
    {
        AuthMiddleware::handle(['Administrador']);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            SessionHelper::flash('error', 'Tu sesión expiró, vuelve a intentarlo.');
            header('Location: ' . APP_URL . '/index.php?route=users');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        try {
            User::update($id, [
                'name'     => trim($_POST['name'] ?? ''),
                'username' => trim($_POST['username'] ?? ''),
                'email'    => trim($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? '', // vacío = no se cambia (ver User::update)
                'role_id'  => (int) ($_POST['role_id'] ?? 0),
            ]);
        } catch (\RuntimeException $e) {
            $error  = $e->getMessage();
            $roles  = Role::all();
            $user   = User::findById($id); // para conservar el id original en el form
            $values = $_POST;
            require BASE_PATH . '/app/Views/users/form.php';
            return;
        }

        SessionHelper::flash('success', 'Usuario actualizado correctamente.');
        header('Location: ' . APP_URL . '/index.php?route=users');
        exit;
    }

    public function delete(): void
    {
        AuthMiddleware::handle(['Administrador']);

        $id      = (int) ($_GET['id'] ?? 0);
        $current = SessionHelper::user();

        // Regla de seguridad simple: nadie puede eliminar su propia cuenta
        // mientras está usándola (evita quedarse sin acceso por accidente).
        if ($current && $current['id'] === $id) {
            SessionHelper::flash('error', 'No puedes eliminar tu propio usuario.');
            header('Location: ' . APP_URL . '/index.php?route=users');
            exit;
        }

        User::delete($id);
        SessionHelper::flash('success', 'Usuario eliminado.');
        header('Location: ' . APP_URL . '/index.php?route=users');
        exit;
    }
}
