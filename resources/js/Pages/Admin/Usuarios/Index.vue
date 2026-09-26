<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import FormFields from './FormFields.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    users: { type: [Object, Array], default: () => ({ data: [] }) },
    roles: { type: Array, default: () => [] },
    departamentos: { type: Array, default: () => [] },
    openModal: { type: Boolean, default: false },
    editingUser: { type: Object, default: null },
});

const page = usePage();
const currentUserId = computed(() => page.props.auth?.user?.id);

const rows = computed(() => (Array.isArray(props.users) ? props.users : props.users?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const selected = ref(null);
const deletingId = ref(null);
const deleting = ref(false);
const search = ref('');

const modalTitle = computed(() => (selected.value?.id ? 'Editar usuario' : 'Nuevo usuario'));

watch(
    () => [props.openModal, props.editingUser],
    ([open, user]) => {
        if (open) {
            selected.value = user;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openCreate = () =>
    router.get(route('admin.usuarios.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const openEdit = (row) =>
    router.get(route('admin.usuarios.index'), { edit: row.id }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.usuarios.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
const askDelete = (id) => {
    deletingId.value = id;
    showConfirm.value = true;
};
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.usuarios.destroy', deletingId.value), {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            showConfirm.value = false;
            deletingId.value = null;
        },
    });
};
const doSearch = () => {
    router.get(
        route('admin.usuarios.index'),
        { search: search.value || undefined },
        { preserveState: true, preserveScroll: true },
    );
};
</script>

<template>
    <Head title="Usuarios y roles — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Usuarios y roles</h3></template>

        <div class="card">
            <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <h3 class="card-title mb-0">Listado</h3>
                <div class="d-flex gap-2">
                    <input
                        v-model="search"
                        type="search"
                        class="form-control form-control-sm"
                        style="width: 200px"
                        placeholder="Buscar…"
                        @keyup.enter="doSearch"
                    />
                    <button type="button" class="btn btn-sm btn-outline-secondary" @click="doSearch">Buscar</button>
                    <button type="button" class="btn btn-sm btn-primary" @click="openCreate">
                        <i class="fa-solid fa-plus me-1"></i>Nuevo
                    </button>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Roles</th>
                            <th>Depto</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="u in rows" :key="u.id">
                            <td>{{ u.id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img
                                        :src="`https://ui-avatars.com/api/?name=${encodeURIComponent(u.name)}&background=0d9488&color=fff&size=64`"
                                        class="rounded-circle"
                                        width="32"
                                        height="32"
                                        alt=""
                                    />
                                    <span>
                                        {{ u.name }}
                                        <span v-if="u.superadmin" class="badge text-bg-warning ms-1">Súper</span>
                                    </span>
                                </div>
                            </td>
                            <td>{{ u.email }}</td>
                            <td>
                                <span
                                    v-for="r in u.roles || []"
                                    :key="r.id || r.name || r"
                                    class="badge text-bg-secondary me-1"
                                >
                                    {{ r.name || r }}
                                </span>
                                <span v-if="!(u.roles || []).length" class="text-muted small">Sin rol</span>
                            </td>
                            <td>{{ u.departamento?.departamento || '—' }}</td>
                            <td>
                                <span class="badge" :class="u.status == 1 ? 'text-bg-success' : 'text-bg-secondary'">
                                    {{ u.status == 1 ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEdit(u)">
                                    Editar
                                </button>
                                <button
                                    v-if="u.id !== currentUserId"
                                    type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    @click="askDelete(u.id)"
                                >
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                        <tr v-if="!rows.length">
                            <td colspan="7" class="text-center text-muted py-4">Sin usuarios</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <BsModal v-model:show="showForm" :title="modalTitle" size="lg" @close="closeForm">
            <FormFields
                :user="selected"
                :roles="roles"
                :departamentos="departamentos"
                embedded
                @cancel="closeForm"
                @saved="closeForm"
            />
        </BsModal>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar usuario"
            message="¿Eliminar este usuario? Se revocarán sus roles."
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
