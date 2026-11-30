<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ProfileController from '@/actions/App/Http/Controllers/Settings/ProfileController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { edit } from '@/routes/profile';

type DatosEmpleado = {
    nombre_completo: string;
    ci: string;
    cargo: string | null;
    unidad: string | null;
    sede: string | null;
    fecha_ingreso: string | null;
};

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Mi perfil', href: edit() }],
    },
});

defineProps<{
    empleado: DatosEmpleado | null;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head title="Mi perfil" />

    <h1 class="sr-only">Mi perfil</h1>

    <div class="flex flex-col space-y-6">
        <Heading
            variant="small"
            title="Datos personales"
            description="Si algún dato es incorrecto, comuníquese con RRHH."
        />

        <dl
            v-if="empleado"
            class="grid gap-x-6 gap-y-3 text-sm sm:grid-cols-2"
        >
            <div>
                <dt class="text-muted-foreground">Nombre</dt>
                <dd class="font-medium">{{ empleado.nombre_completo }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">CI</dt>
                <dd class="font-medium">{{ empleado.ci }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Cargo</dt>
                <dd class="font-medium">{{ empleado.cargo ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Unidad</dt>
                <dd class="font-medium">{{ empleado.unidad ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Sede</dt>
                <dd class="font-medium">{{ empleado.sede ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-muted-foreground">Fecha de ingreso</dt>
                <dd class="font-medium">{{ empleado.fecha_ingreso ?? '—' }}</dd>
            </div>
        </dl>
        <p v-else class="text-sm text-muted-foreground">
            Cuenta técnica sin empleado asociado.
        </p>

        <Heading
            variant="small"
            title="Cuenta"
            description="El correo se usa solo para recuperar la contraseña."
        />

        <Form
            v-bind="ProfileController.update.form()"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="username">Usuario</Label>
                <Input
                    id="username"
                    class="mt-1 block w-full"
                    :default-value="user.username"
                    disabled
                />
            </div>

            <div class="grid gap-2">
                <Label for="email">Correo electrónico</Label>
                <Input
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    name="email"
                    :default-value="user.email ?? ''"
                    autocomplete="email"
                    placeholder="nombre@ejemplo.gob.bo"
                />
                <InputError class="mt-2" :message="errors.email" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing" data-test="update-profile-button">
                    Guardar
                </Button>
            </div>
        </Form>
    </div>
</template>
