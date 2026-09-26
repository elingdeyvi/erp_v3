<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    user: { type: Object, default: null },
    roles: { type: Array, default: () => [] },
    departamentos: { type: Array, default: () => [] },
    embedded: { type: Boolean, default: false },
});
const emit = defineEmits(['cancel', 'saved']);

const editing = computed(() => !!props.user?.id);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    departamento_id: '',
    status: 1,
    superadmin: false,
    roles: [],
});

const hydrate = (u) => {
    form.name = u?.name ?? '';
    form.email = u?.email ?? '';
    form.password = '';
    form.password_confirmation = '';
    form.departamento_id = u?.departamento_id ?? '';
    form.status = u?.status ?? 1;
    form.superadmin = !!u?.superadmin;
    form.roles = [...(u?.roles ?? [])];
    form.clearErrors();
};

hydrate(props.user);

watch(
    () => props.user,
    (u) => hydrate(u),
);

const toggleRole = (name) => {
    const idx = form.roles.indexOf(name);
    if (idx >= 0) form.roles.splice(idx, 1);
    else form.roles.push(name);
};

const submit = () => {
    const opts = {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    };
    if (editing.value) {
        form.put(route('admin.usuarios.update', props.user.id), opts);
    } else {
        form.post(route('admin.usuarios.store'), opts);
    }
};
</script>

<template>
    <form class="row g-3" @submit.prevent="submit">
        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input v-model="form.name" class="form-control" :class="{ 'is-invalid': form.errors.name }" required />
            <div v-if="form.errors.name" class="invalid-feedback d-block">{{ form.errors.name }}</div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Correo</label>
            <input v-model="form.email" type="email" class="form-control" :class="{ 'is-invalid': form.errors.email }" required />
            <div v-if="form.errors.email" class="invalid-feedback d-block">{{ form.errors.email }}</div>
        </div>
        <div class="col-md-6">
            <label class="form-label">{{ editing ? 'Nueva contraseña (opc.)' : 'Contraseña' }}</label>
            <input
                v-model="form.password"
                type="password"
                class="form-control"
                :class="{ 'is-invalid': form.errors.password }"
                :required="!editing"
                autocomplete="new-password"
            />
            <div v-if="form.errors.password" class="invalid-feedback d-block">{{ form.errors.password }}</div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Confirmar contraseña</label>
            <input
                v-model="form.password_confirmation"
                type="password"
                class="form-control"
                :required="!editing || !!form.password"
                autocomplete="new-password"
            />
        </div>
        <div class="col-md-6">
            <label class="form-label">Departamento</label>
            <select v-model="form.departamento_id" class="form-select">
                <option value="">—</option>
                <option v-for="d in departamentos" :key="d.id_departamento" :value="d.id_departamento">
                    {{ d.departamento }}
                </option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Estado</label>
            <select v-model="form.status" class="form-select">
                <option :value="1">Activo</option>
                <option :value="0">Inactivo</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <div class="form-check mb-2">
                <input id="superadmin" v-model="form.superadmin" class="form-check-input" type="checkbox" />
                <label class="form-check-label" for="superadmin">Súper admin</label>
            </div>
        </div>

        <div class="col-12">
            <label class="form-label d-block">Roles</label>
            <div v-if="form.errors.roles" class="text-danger small mb-2">{{ form.errors.roles }}</div>
            <div class="roles-grid">
                <label v-for="role in roles" :key="role.id" class="role-chip" :class="{ active: form.roles.includes(role.name) }">
                    <input
                        type="checkbox"
                        class="form-check-input me-2"
                        :checked="form.roles.includes(role.name)"
                        @change="toggleRole(role.name)"
                    />
                    {{ role.name }}
                </label>
            </div>
        </div>

        <div class="col-12 form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>

<style scoped>
.roles-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}
.role-chip {
    display: inline-flex;
    align-items: center;
    padding: 0.4rem 0.65rem;
    border: 1px solid var(--bs-border-color);
    border-radius: 0.5rem;
    font-size: 0.85rem;
    cursor: pointer;
    margin: 0;
    user-select: none;
}
.role-chip.active {
    border-color: var(--app-primary);
    background: var(--app-primary-subtle);
    color: var(--app-primary-text-emphasis);
    font-weight: 600;
}
</style>
