# Sistema de Rifa - Laravel

## Certamen 2 - PHP y Servicios Web

Universidad de Playa Ancha

Facultad de Ingeniería

Departamento de Ciencia de Datos e Informática

## Descripción

Sistema de administración de rifas desarrollado mediante Laravel, utilizando la arquitectura MVC (Modelo-Vista-Controlador).

Este proyecto corresponde a la migración del sistema desarrollado anteriormente en PHP nativo, conservando sus funcionalidades y diseño visual e incorporando los mecanismos de autenticación de Laravel y JWT.

## Tecnologías utilizadas

- PHP 8.4
- Laravel 13
- Composer
- Blade
- Tailwind CSS
- JavaScript
- SQLite
- Archivos JSON
- JWT Authentication
- Postman
- Git y GitHub

## Funcionalidades web

- Inicio de sesión mediante Laravel.
- CAPTCHA matemático aleatorio.
- Protección de rutas mediante middleware.
- Panel de administración.
- Reserva de 100 números de rifa.
- Eliminación de reservas.
- Persistencia de información.
- Cálculo automático del total de reservas.
- Búsqueda de participantes.
- Carga de comprobantes PDF, JPG y PNG.
- Visualización protegida de comprobantes.
- Cierre de sesión.

## Funcionalidades API REST

- Autenticación mediante JWT.
- Listado de participantes.
- Listado de premios.
- Registro de participantes.
- Actualización de participantes.
- Eliminación de participantes.
- Validación de números de rifa repetidos.
- Invalidación del token al cerrar sesión.

## Arquitectura MVC

El proyecto separa las responsabilidades mediante:

- Modelos: administración y procesamiento de datos.
- Vistas: interfaces de usuario mediante Blade.
- Controladores: procesamiento de solicitudes.
- Rutas: definición de los servicios web y API.
- Middleware: protección de rutas.
- Servicios: lectura y escritura de archivos JSON.

## Almacenamiento

SQLite se utiliza para almacenar usuarios, sesiones y caché.

Los participantes, premios y reservas se almacenan mediante archivos JSON privados.

Los comprobantes se almacenan en una carpeta privada y requieren autenticación para su visualización.

## Requisitos de instalación

- PHP 8.3 o superior, compatible con las dependencias instaladas.
- Composer.
- Git.
- Extensiones PHP requeridas por Laravel, incluyendo Sodium y PDO SQLite.

## Instalación

1. Clonar el repositorio:

   `git clone https://github.com/Sebaharu/-proyecto_rifa_laravel.git`

2. Ingresar al proyecto:

   `cd -proyecto_rifa_laravel`

3. Instalar las dependencias:

   `composer install`

4. Crear el archivo .env a partir de .env.example.

   En PowerShell:

   `Copy-Item .env.example .env`

5. Generar la clave de Laravel:

   `php artisan key:generate`

6. Crear la base de datos SQLite si no existe.

   En PowerShell:

   `if (!(Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }`

7. Ejecutar las migraciones:

   `php artisan migrate`

8. Crear el usuario de prueba:

   `php artisan db:seed --class=UsuarioSeeder`

9. Inicializar los archivos JSON:

   `php artisan rifa:inicializar`

10. Generar la clave JWT:

    `php artisan jwt:secret`

11. Limpiar la configuración almacenada:

    `php artisan config:clear`

12. Iniciar el servidor:

    `php artisan serve`

## Acceso al sistema

URL: http://127.0.0.1:8000

Credenciales de demostración:

- Usuario: userupla
- Contraseña: upla123

Estas credenciales se utilizan exclusivamente con fines académicos.

## Endpoints API REST

| Método | Endpoint | Autenticación JWT |
|---|---|---|
| GET | /api/estado | No |
| POST | /api/login | No |
| GET | /api/usuario | Sí |
| GET | /api/participantes | Sí |
| GET | /api/premios | Sí |
| POST | /api/participantes | Sí |
| PUT | /api/participantes/{id} | Sí |
| DELETE | /api/participantes/{id} | Sí |
| POST | /api/logout | Sí |

Las solicitudes protegidas deben incluir el encabezado Authorization con un Bearer Token válido.

Se recomienda realizar las pruebas mediante Postman utilizando el encabezado Accept: application/json.

## Seguridad

- Contraseñas almacenadas mediante hash.
- Protección CSRF en formularios POST web.
- Autenticación mediante sesiones de Laravel.
- Autenticación API mediante JWT.
- Invalidación de tokens.
- Validación de datos.
- Validación de tipos y tamaños de archivos.
- Bloqueo de archivos durante operaciones de escritura.
- Exclusión de claves secretas y datos privados del repositorio.

## Proyecto anterior

https://github.com/Sebaharu/-proyecto_rifa

## Proyecto académico

Universidad de Playa Ancha.

Asignatura PHP y Servicios Web.