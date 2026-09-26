<script setup>
import BsModal from '@/Components/BsModal.vue';
import InputError from '@/Components/InputError.vue';
import { useForm } from '@inertiajs/vue3';
import { nextTick, ref } from 'vue';

const confirmingUserDeletion = ref(false);
const passwordInput = ref(null);

const form = useForm({
    password: '',
});

const confirmUserDeletion = () => {
    confirmingUserDeletion.value = true;
    nextTick(() => passwordInput.value?.focus());
};

const deleteUser = () => {
    form.delete(route('profile.destroy'), {
        preserveScroll: true,
        onSuccess: () => closeModal(),
        onError: () => passwordInput.value?.focus(),
        onFinish: () => form.reset(),
    });
};

const closeModal = () => {
    confirmingUserDeletion.value = false;
    form.clearErrors();
    form.reset();
};
</script>

<template>
    <div>
        <p class="text-muted small mb-3">
            Al eliminar tu cuenta se cerrará la sesión y se borrarán tus datos de acceso.
            Esta acción no se puede deshacer.
        </p>

        <button type="button" class="btn btn-outline-danger" @click="confirmUserDeletion">
            Eliminar mi cuenta
        </button>

        <BsModal
            v-model:show="confirmingUserDeletion"
            title="Confirmar eliminación"
            size="sm"
            @close="closeModal"
        >
            <p class="mb-3">
                Escribe tu contraseña para confirmar que deseas eliminar permanentemente tu cuenta.
            </p>

            <div class="mb-0">
                <label class="form-label" for="delete_password">Contraseña</label>
                <input
                    id="delete_password"
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    class="form-control"
                    :class="{ 'is-invalid': form.errors.password }"
                    placeholder="Contraseña"
                    autocomplete="current-password"
                    @keyup.enter="deleteUser"
                />
                <InputError :message="form.errors.password" />
            </div>

            <template #footer>
                <button type="button" class="btn btn-secondary" @click="closeModal">Cancelar</button>
                <button
                    type="button"
                    class="btn btn-danger"
                    :disabled="form.processing"
                    @click="deleteUser"
                >
                    Sí, eliminar cuenta
                </button>
            </template>
        </BsModal>
    </div>
</template>
