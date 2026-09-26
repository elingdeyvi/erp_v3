<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    proyectos: { type: [Object, Array], default: () => ({ data: [] }) },
    openModal: { type: Boolean, default: false },
    proyecto: { type: Object, default: null },
    clientes: { type: Array, default: () => [] },
    centros: { type: Array, default: () => [] },
    canManage: { type: Boolean, default: false },
});

const rows = computed(() => (Array.isArray(props.proyectos) ? props.proyectos : props.proyectos?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const selected = ref(null);
const deletingId = ref(null);
const deleting = ref(false);

watch(
    () => [props.openModal, props.proyecto],
    ([open, proyecto]) => {
        if (open) {
            selected.value = proyecto;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openCreate = () => router.get(route('admin.proyectos.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const openEdit = (row) => router.get(route('admin.proyectos.index'), { edit: row.id_proyecto }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.proyectos.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
const askDelete = (id) => {
    deletingId.value = id;
    showConfirm.value = true;
};
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.proyectos.destroy', deletingId.value), {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            showConfirm.value = false;
            deletingId.value = null;
        },
    });
};
</script>

<template>
    <Head title="Proyectos / Obra — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Proyectos / Obra</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <button v-if="canManage" type="button" class="btn btn-sm btn-primary" @click="openCreate">
                    <i class="fa-solid fa-plus me-1"></i>Nuevo
                </button>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Clave</th>
                            <th>Nombre</th>
                            <th>Cliente</th>
                            <th>Avance</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="p in rows" :key="p.id_proyecto">
                            <td>{{ p.id_proyecto }}</td>
                            <td>{{ p.clave || '—' }}</td>
                            <td>{{ p.nombre }}</td>
                            <td>{{ p.cliente?.name || '—' }}</td>
                            <td>
                                <div class="progress" style="height: 18px; min-width: 80px">
                                    <div
                                        class="progress-bar"
                                        role="progressbar"
                                        :style="{ width: `${Number(p.avance_pct || 0)}%` }"
                                    >
                                        {{ Number(p.avance_pct || 0) }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge" :class="p.status == 1 ? 'text-bg-success' : 'text-bg-secondary'">
                                    {{ p.status == 1 ? 'Activo' : 'Cerrado' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <button v-if="canManage" type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEdit(p)">Editar</button>
                                <button v-if="canManage" type="button" class="btn btn-sm btn-outline-danger" @click="askDelete(p.id_proyecto)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <BsModal :show="showForm" :title="selected?.id_proyecto ? 'Editar proyecto' : 'Nuevo proyecto'" @close="closeForm">
            <FormFields
                :proyecto="selected"
                :clientes="clientes"
                :centros="centros"
                @cancel="closeForm"
                @saved="closeForm"
            />
        </BsModal>
        <ConfirmModal
            :show="showConfirm"
            title="Eliminar proyecto"
            message="¿Eliminar este proyecto?"
            :processing="deleting"
            @confirm="confirmDelete"
            @cancel="showConfirm = false"
        />
    </AuthenticatedLayout>
</template>
