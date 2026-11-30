import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

/**
 * Permisos del usuario actual para mostrar u ocultar opciones del menú.
 * Es solo una ayuda visual: el backend vuelve a verificar cada permiso.
 */
export function usePermisos() {
    const page = usePage();

    const permisos = computed(() => page.props.auth.permisos ?? []);
    const roles = computed(() => page.props.auth.roles ?? []);
    const esJefe = computed(() => page.props.auth.esJefe ?? false);

    const puede = (permiso: string) => permisos.value.includes(permiso);
    const tieneRol = (rol: string) => roles.value.includes(rol);

    return { permisos, roles, esJefe, puede, tieneRol };
}
