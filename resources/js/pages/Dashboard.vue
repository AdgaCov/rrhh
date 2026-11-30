<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { dashboard } from '@/routes';

type Resumen = {
    empleados_activos?: number;
    boletas_pendientes_rrhh?: number;
    documentos_por_vencer?: number;
    biometricos_sin_contacto?: number;
    boletas_pendientes_jefe?: number;
};

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Panel', href: dashboard() }],
    },
});

const props = defineProps<{
    resumen: Resumen;
    misMarcacionesHoy: string[];
    tieneEmpleado: boolean;
}>();

const page = usePage();
const nombre = computed(() => page.props.auth.user.name);

const hoy = new Intl.DateTimeFormat('es-BO', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    timeZone: 'America/La_Paz',
}).format(new Date());

type Tarjeta = { titulo: string; valor: number; detalle: string; alerta?: boolean };

const tarjetas = computed<Tarjeta[]>(() => {
    const r = props.resumen;
    const lista: Tarjeta[] = [];

    if (r.boletas_pendientes_jefe !== undefined) {
        lista.push({
            titulo: 'Boletas de mi unidad',
            valor: r.boletas_pendientes_jefe,
            detalle: 'pendientes de su aprobación',
            alerta: r.boletas_pendientes_jefe > 0,
        });
    }

    if (r.empleados_activos !== undefined) {
        lista.push(
            {
                titulo: 'Empleados activos',
                valor: r.empleados_activos,
                detalle: 'con estado activo',
            },
            {
                titulo: 'Boletas para RRHH',
                valor: r.boletas_pendientes_rrhh ?? 0,
                detalle: 'esperan aprobación de RRHH',
                alerta: (r.boletas_pendientes_rrhh ?? 0) > 0,
            },
            {
                titulo: 'Documentos por vencer',
                valor: r.documentos_por_vencer ?? 0,
                detalle: 'en los próximos 30 días',
                alerta: (r.documentos_por_vencer ?? 0) > 0,
            },
            {
                titulo: 'Biométricos sin contacto',
                valor: r.biometricos_sin_contacto ?? 0,
                detalle: 'más de 30 min sin comunicarse',
                alerta: (r.biometricos_sin_contacto ?? 0) > 0,
            },
        );
    }

    return lista;
});
</script>

<template>
    <Head title="Panel" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4 md:p-6">
        <header class="space-y-1">
            <p class="text-sm text-muted-foreground first-letter:uppercase">
                {{ hoy }}
            </p>
            <h1 class="text-2xl font-semibold tracking-tight">
                Hola, {{ nombre }}
            </h1>
        </header>

        <section
            v-if="tarjetas.length"
            class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"
            aria-label="Resumen"
        >
            <article
                v-for="t in tarjetas"
                :key="t.titulo"
                class="rounded-xl border p-4"
                :class="
                    t.alerta
                        ? 'border-amber-500/50 bg-amber-500/5'
                        : 'border-sidebar-border/70 dark:border-sidebar-border'
                "
            >
                <p class="text-sm text-muted-foreground">{{ t.titulo }}</p>
                <p class="mt-1 text-3xl font-semibold tabular-nums">
                    {{ t.valor }}
                </p>
                <p class="mt-1 text-xs text-muted-foreground">
                    {{ t.detalle }}
                </p>
            </article>
        </section>

        <section
            v-if="tieneEmpleado"
            class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border"
        >
            <h2 class="font-medium">Mis marcaciones de hoy</h2>
            <ul
                v-if="misMarcacionesHoy.length"
                class="mt-3 flex flex-wrap gap-2"
            >
                <li
                    v-for="hora in misMarcacionesHoy"
                    :key="hora"
                    class="rounded-md bg-muted px-3 py-1 font-mono text-sm tabular-nums"
                >
                    {{ hora }}
                </li>
            </ul>
            <p v-else class="mt-2 text-sm text-muted-foreground">
                Todavía no hay marcaciones registradas hoy.
            </p>
        </section>
    </div>
</template>
