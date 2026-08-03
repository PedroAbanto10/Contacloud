# ContaCloudPerú — Fase 1

ERP para estudios contables peruanos. Este entregable corresponde **únicamente a la Fase 1**, según lo acordado:

1. Estructura profesional del proyecto (MVC)
2. Base de datos inicial
3. Sistema de Login
4. Dashboard vacío
5. Menú lateral
6. Sistema de usuarios (CRUD + roles)
7. Explicación de cada archivo (este documento)
8. Quedo a la espera de tu aprobación antes de iniciar la Fase 2

---

## 1. Estructura del proyecto

```
contacloudperu/
├── app/
│   ├── Config/
│   │   └── Database.php          Conexión PDO a MySQL (singleton)
│   ├── Controllers/
│   │   ├── AuthController.php    Login / Logout
│   │   ├── DashboardController.php
│   │   └── UserController.php    CRUD de usuarios
│   ├── Models/
│   │   ├── User.php              Consultas SQL de la tabla users
│   │   └── Role.php              Consultas SQL de la tabla roles
│   ├── Helpers/
│   │   ├── SessionHelper.php     Login/logout de sesión, roles, mensajes flash
│   │   └── Csrf.php              Protección contra CSRF en formularios
│   ├── Middleware/
│   │   └── AuthMiddleware.php    Bloquea rutas si no hay sesión o rol permitido
│   └── Views/
│       ├── layouts/               header.php, sidebar.php, footer.php (compartidos)
│       ├── auth/login.php
│       ├── dashboard/index.php
│       └── users/ (index.php, form.php)
├── config/
│   └── config.php                Constantes de BD, autoloader, sesión
├── routes/
│   └── web.php                   Tabla de rutas (?route=xxx -> Controlador@método)
├── database/
│   ├── schema.sql                Tablas roles + users
│   └── seed.php                  Crea el usuario Administrador inicial
├── public/                        ÚNICA carpeta que debe quedar expuesta al público
│   ├── index.php                 Front Controller (punto de entrada único)
│   ├── .htaccess
│   └── assets/
│       ├── css/style.css
│       └── js/app.js
└── README.md
```

### Por qué esta estructura (MVC)
- **Models**: hablan con la base de datos. Nadie más ejecuta SQL directo.
- **Controllers**: reciben la petición, llaman al Model, y eligen qué View mostrar. No tienen HTML ni SQL.
- **Views**: solo HTML + variables ya calculadas. No tienen lógica de negocio.
- **Helpers/Middleware**: código reutilizable transversal (sesión, seguridad).
- **public/**: es la única carpeta que se configura como "raíz web" en el hosting. Todo lo demás (`app/`, `config/`, `database/`, `routes/`) queda **fuera del alcance público**, por seguridad — nadie puede abrir `config.php` directo desde el navegador.

---

## 2. Base de datos

**`database/schema.sql`** crea dos tablas:

- **`roles`**: catálogo fijo (Administrador, Supervisor, Asistente, Practicante). "Cliente" se agregará en la fase del Portal del Cliente.
- **`users`**: cada usuario pertenece a un rol (`role_id`), y su contraseña se guarda **siempre cifrada** con `password_hash()` (bcrypt) — nunca en texto plano.

**`database/seed.php`** es un script que se ejecuta **una sola vez**, por línea de comandos, para crear el usuario Administrador inicial (no se guarda una contraseña "quemada" en el `.sql`, se genera ahí mismo con el cifrado correcto).

---

## 3. Sistema de Login

- **`AuthController.php`**: `showLoginForm()` muestra el formulario; `login()` valida usuario/contraseña con `password_verify()` y guarda la sesión; `logout()` la destruye.
- **`Csrf.php`**: cada formulario incluye un token oculto que se verifica al recibir el envío, para bloquear ataques de falsificación de solicitud.
- **`SessionHelper.php`**: guarda quién está logueado y su rol, y maneja los mensajes de error/éxito que se muestran una sola vez tras redirigir.

---

## 4. Dashboard (vacío, por diseño)

`DashboardController` + `Views/dashboard/index.php` muestran la estructura visual completa (tarjetas de KPIs), pero con **valores en "—"**, porque los módulos que alimentan esos datos (Clientes, Declaraciones, Cobranza) todavía no existen — se construyen en las siguientes fases. Cuando lleguen, solo se reemplaza el valor fijo por una consulta real.

---

## 5. Menú lateral

`Views/layouts/sidebar.php` ya muestra **todos** los módulos planeados del proyecto (Clientes, Declaraciones, Contabilidad, Planillas, Cobranza, Agenda, Documentos, Reportes), aunque la mayoría aparecen marcados "Próx." (deshabilitados) porque aún no están construidos. "Usuarios" solo es visible para Administrador y Supervisor.

---

## 6. Sistema de usuarios

CRUD completo en `UserController.php` + vistas en `Views/users/`:

| Acción | Quién puede |
|---|---|
| Ver listado | Administrador, Supervisor |
| Crear / Editar / Eliminar | Solo Administrador |

Reglas de seguridad incluidas: nadie puede eliminar su propia cuenta; la contraseña solo se reemplaza si se escribe una nueva al editar (si se deja vacía, se conserva la anterior).

---

## Cómo instalarlo (ambiente local)

Necesitas un servidor con **PHP 8** y **MySQL** — por ejemplo XAMPP, WAMP o Laragon.

1. Copia la carpeta `contacloudperu` dentro de tu carpeta de servidor (ej. `htdocs`).
2. Crea la base de datos importando `database/schema.sql` (desde phpMyAdmin o `mysql -u root -p < database/schema.sql`).
3. Abre `config/config.php` y verifica los datos de conexión (`DB_HOST`, `DB_USER`, `DB_PASS`) y `APP_URL` según tu entorno.
4. Ejecuta una sola vez, desde la terminal, dentro de la carpeta del proyecto:
   ```
   php database/seed.php
   ```
   Esto crea el usuario administrador:
   - **Usuario:** `admin`
   - **Contraseña:** `Admin123!`
   *(cámbiala después de tu primer ingreso, desde el módulo de Usuarios)*
5. Abre en el navegador: `http://localhost/contacloudperu/public/index.php?route=login`

En producción (`www.contacloudpe.com`), el hosting debe apuntar la raíz del dominio a la carpeta `public/` — así `app/`, `config/` y `database/` quedan inaccesibles desde internet.

---

## Seguridad ya incluida en esta fase

- Contraseñas cifradas con `password_hash()` / `password_verify()` (bcrypt).
- Consultas 100% preparadas con PDO (`PDO::ATTR_EMULATE_PREPARES => false`) — protección contra inyección SQL.
- Token CSRF en los formularios de login y de usuarios.
- `session_regenerate_id()` al iniciar sesión (previene *session fixation*).
- Control de acceso por rol en cada controlador (`AuthMiddleware`).
- `public/` como única carpeta expuesta al servidor web.

---

## Quedo a la espera de tu aprobación

Con esto termina la **Fase 1** completa. Cuando la revises y la apruebes, seguimos con la **Fase 2**: Declaraciones, Agenda Tributaria y Gestión de Tareas.
