<script setup>
import InputError from '@/Components/InputError.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value?.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value?.focus();
            }
        },
    });
};
</script>

<template>
    <form id="cambiar-password" @submit.prevent="updatePassword">
        <p class="text-muted small mb-3">
            Usa una contraseña segura y que no compartas con nadie.
        </p>

        <div class="mb-3">
            <label class="form-label" for="current_password">Contraseña actual</label>
            <input
                id="current_password"
                ref="currentPasswordInput"
                v-model="form.current_password"
                type="password"
                class="form-control"
                :class="{ 'is-invalid': form.errors.current_password }"
                autocomplete="current-password"
            />
            <InputError :message="form.errors.current_password" />
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Nueva contraseña</label>
            <input
                id="password"
                ref="passwordInput"
                v-model="form.password"
                type="password"
                class="form-control"
                :class="{ 'is-invalid': form.errors.password }"
                autocomplete="new-password"
            />
            <InputError :message="form.errors.password" />
        </div>

        <div class="mb-3">
            <label class="form-label" for="password_confirmation">Confirmar nueva contraseña</label>
            <input
                id="password_confirmation"
                v-model="form.password_confirmation"
                type="password"
                class="form-control"
                :class="{ 'is-invalid': form.errors.password_confirmation }"
                autocomplete="new-password"
            />
            <InputError :message="form.errors.password_confirmation" />
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary" :disabled="form.processing">
                Actualizar contraseña
            </button>
            <span v-if="form.recentlySuccessful" class="text-success small">Contraseña actualizada.</span>
        </div>
    </form>
</template>
