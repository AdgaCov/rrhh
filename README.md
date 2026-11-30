# Sistema de RR.HH. y asistencias

Laravel 13 + MariaDB + Vue 3 (Inertia). El modelo de datos está descrito en
`../modelo-bd-sistema-rrhh.md` y el esquema visual en `../esquema-sistema-rrhh.html`.

## Requisitos en esta máquina

- PHP 8.3 de Laragon: `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`
  (el PHP 8.2 de XAMPP que está en el PATH no tiene `gd` ni `intl`).
- MariaDB 10.4 de XAMPP (`C:\xampp\mysql`), base `sistema_rrhh`, usuario `root` sin clave.
- Node 24 y npm.

## Puesta en marcha

```bash
composer install
npm install
cp .env.example .env && php artisan key:generate   # solo la primera vez
php artisan migrate --seed                         # tablas, roles, catálogos y cuenta admin
php artisan db:seed --class=DemoSeeder             # opcional, datos de ejemplo (solo local)
npm run build                                      # o: npm run dev
php artisan serve
```

`AdminSeeder` crea la cuenta técnica `admin`. Si no se define `ADMIN_PASSWORD` en `.env`,
genera una contraseña temporal y la muestra una sola vez en la consola. Se exige cambiarla
en el primer ingreso.

Usuarios del `DemoSeeder` (contraseña `password`): `rrhh.demo`, `jefe.demo` (jefe de la
Unidad de TI), `usuario.demo`.

## Pruebas

```bash
php artisan test
```

Las pruebas usan SQLite en memoria (ver `phpunit.xml`).

## Qué está hecho (fase 1: base)

- 18 migraciones en el orden del modelo, con las dos claves foráneas cruzadas en migraciones aparte.
- 28 modelos con `$table` explícito, relaciones, `SoftDeletes` donde corresponde y auditoría
  (`spatie/laravel-activitylog`).
- 20 enums de PHP para los estados (columnas VARCHAR, sin ENUM de MariaDB).
- Roles `admin`, `rrhh`, `usuario` y sus permisos (`spatie/laravel-permission`).
- Login por `username`, bloqueo temporal tras 5 intentos, cuentas desactivadas,
  cambio obligatorio de contraseña, registro de ingresos e intentos fallidos.
- Reglas del modelo ya implementadas en los modelos:
  - una sola credencial vigente (`Credencial::emitir`)
  - marcaciones inmutables; correcciones `agregar` / `anular` (`CorreccionMarcacion`)
  - libro de vacaciones sin ediciones ni borrados; saldo = suma (`Empleado::saldoVacaciones`)
  - prioridad de excepciones de horario empleado → unidad → sede → general
  - horario vigente en una fecha (`Empleado::horarioVigenteEn`)
- Panel inicial según rol, perfil del empleado y textos en español.

## Siguientes fases sugeridas

1. Administración: sedes, unidades (organigrama), cargos, empleados y usuarios.
2. File del empleado y credenciales con QR (`/verificar/{codigo}`).
3. Biométricos ZKTeco (ADMS push y pull), recepción de marcaciones.
4. Horarios, feriados y excepciones.
5. Boletas con aprobación jefe → RRHH y vacaciones.
6. Cálculo de `asistencia_diaria` y reportes.
7. Plantillas, importaciones Excel, notificaciones y panel de auditoría.
