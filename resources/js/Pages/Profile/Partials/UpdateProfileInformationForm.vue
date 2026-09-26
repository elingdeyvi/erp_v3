<script setup>
import InputError from '@/Components/InputError.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
const roles = computed(() => page.props.auth.roles || []);

const form = useForm({
    name: user.value.name,
    email: user.value.email,
});
</script>

<template>
    <form @submit.prevent="form.patch(route('profile.update'))">
        <div v-if="roles.length" class="mb-3">
            <span class="text-muted small d-block mb-1">Roles</span>
            <span
                v-for="role in roles"
                :key="role"
                class="badge text-bg-secondary me-1"
            >
                {{ role }}
            </span>
        </div>

        <div class="mb-3">
            <label class="form-label" for="name">Nombre</label>
            <input
                id="name"
                v-model="form.name"
                type="text"
                class="form-control"
                :class="{ 'is-invalid': form.errors.name }"
                required
                autofocus
                autocomplete="name"
            />
            <InputError :message="form.errors.name" />
        </div>

        <div class="mb-3">
            <label class="form-label" for="email">Correo</label>
            <input
                id="email"
                v-model="form.email"
                type="email"
                class="form-control"
                :class="{ 'is-invalid': form.errors.email }"
                required
                autocomplete="username"
            />
            <InputError :message="form.errors.email" />
        </div>

        <div v-if="mustVerifyEmail && user.email_verified_at === null" class="alert alert-warning py-2">
            Tu correo no está verificado.
            <Link
                :href="route('verification.send')"
                method="post"
                as="button"
                class="btn btn-link btn-sm p-0 align-baseline"
            >
                Reenviar correo de verificación
            </Link>
            <div v-show="status === 'verification-link-sent'" class="small text-success mt-1">
                Se envió un nuevo enlace de verificación.
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary" :disabled="form.processing">
                Guardar cambios
            </button>
            <span v-if="form.recentlySuccessful" class="text-success small">Guardado.</span>
        </div>
    </form>
</template>
