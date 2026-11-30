<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Roles y permisos del modelo. El jefe inmediato NO es un rol:
 * es quien figura en unidades.jefe_empleado_id.
 */
class RolesPermisosSeeder extends Seeder
{
    public const USUARIO = [
        'perfil.ver',
        'file.ver_propio',
        'credencial.ver_propia',
        'marcaciones.ver_propias',
        'boletas.solicitar',
    ];

    public const RRHH = [
        'usuarios.crear',
        'empleados.gestionar',
        'files.gestionar',
        'credenciales.emitir',
        'horarios.gestionar',
        'asistencia.corregir',
        'boletas.aprobar_rrhh',
        'vacaciones.ver_saldos',
        'reportes.ver',
    ];

    public const SOLO_ADMIN = [
        'biometricos.gestionar',
        'plantillas.gestionar',
        'configuracion.gestionar',
        'auditoria.ver',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach ([...self::USUARIO, ...self::RRHH, ...self::SOLO_ADMIN] as $permiso) {
            Permission::findOrCreate($permiso, 'web');
        }

        // Todo empleado con cuenta puede usar las funciones propias, incluidos RRHH y Admin.
        Role::findOrCreate('usuario', 'web')->syncPermissions(self::USUARIO);
        Role::findOrCreate('rrhh', 'web')->syncPermissions([...self::USUARIO, ...self::RRHH]);
        Role::findOrCreate('admin', 'web')->syncPermissions([...self::USUARIO, ...self::RRHH, ...self::SOLO_ADMIN]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
