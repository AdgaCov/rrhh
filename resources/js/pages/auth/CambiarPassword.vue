<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { logout } from '@/routes';
import { update } from '@/routes/password/cambiar';

defineOptions({
    layout: {
        title: 'Cambie su contraseña',
        description:
            'Por seguridad, debe elegir una contraseña nueva antes de continuar.',
    },
});

defineProps<{
    passwordRules: string;
}>();
</script>

<template>
    <Head title="Cambiar contraseña" />

    <Form
        v-bind="update.form()"
        :reset-on-success="[
            'current_password',
            'password',
            'password_confirmation',
        ]"
        v-slot="{ errors, processing }"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="current_password">Contraseña actual</Label>
                <PasswordInput
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    autofocus
                    required
                />
                <InputError :message="errors.current_password" />
            </div>

            <div class="grid gap-2">
                <Label for="password">Contraseña nueva</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    required
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="grid gap-2">
                <Label for="password_confirmation">Repita la contraseña nueva</Label>
                <PasswordInput
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    required
                    :passwordrules="passwordRules"
                />
                <InputError :message="errors.password_confirmation" />
            </div>

            <Button type="submit" class="w-full" :disabled="processing">
                <Spinner v-if="processing" />
                Guardar contraseña
            </Button>

            <Link
                :href="logout()"
                as="button"
                class="text-center text-sm text-muted-foreground underline underline-offset-4"
            >
                Cerrar sesión
            </Link>
        </div>
    </Form>
</template>
