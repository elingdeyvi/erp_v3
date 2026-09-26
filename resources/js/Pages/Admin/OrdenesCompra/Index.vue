<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import BsModal from '@/Components/BsModal.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import ModuleGroupTabs from '@/Components/ModuleGroupTabs.vue';
import FormFields from './FormFields.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    ordenes: { type: [Object, Array], default: () => ({ data: [] }) },
    openModal: { type: Boolean, default: false },
    orden: { type: Object, default: null },
    proveedores: { type: Array, default: () => [] },
    departamentos: { type: Array, default: () => [] },
    centros: { type: Array, default: () => [] },
    proyectos: { type: Array, default: () => [] },
    ivas: { type: Array, default: () => [] },
    monedas: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    unidades: { type: Array, default: () => [] },
});

const rows = computed(() => (Array.isArray(props.ordenes) ? props.ordenes : props.ordenes?.data ?? []));
const showForm = ref(false);
const showConfirm = ref(false);
const selected = ref(null);
const deletingId = ref(null);
const deleting = ref(false);
const modalTitle = computed(() => (selected.value?.id_orden_compra ? 'Editar orden de compra' : 'Nueva orden de compra'));

watch(
    () => [props.openModal, props.orden],
    ([open, orden]) => {
        if (open) {
            selected.value = orden;
            showForm.value = true;
        }
    },
    { immediate: true },
);

const openCreate = () => router.get(route('admin.ordenes-compras.index'), { create: 1 }, { preserveState: true, preserveScroll: true });
const openEdit = (id) => router.get(route('admin.ordenes-compras.index'), { edit: id }, { preserveState: true, preserveScroll: true });
const closeForm = () => {
    showForm.value = false;
    selected.value = null;
    router.get(route('admin.ordenes-compras.index'), {}, { preserveState: true, preserveScroll: true, replace: true });
};
const askDelete = (id) => { deletingId.value = id; showConfirm.value = true; };
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.ordenes-compras.destroy', deletingId.value), {
        preserveScroll: true,
        onFinish: () => { deleting.value = false; showConfirm.value = false; deletingId.value = null; },
    });
};
</script>

<template>
    <Head title="Órdenes de compra — ObraLink ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Órdenes de compra</h3></template>
        <ModuleGroupTabs group="compras" />
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <button type="button" class="btn btn-sm btn-primary" @click="openCreate"><i class="fa-solid fa-plus me-1"></i>Nueva</button>
            </div>
            <table class="table mb-0">
                <thead><tr><th>ID</th><th>Documento</th><th>Fecha</th><th>Proveedor</th><th>Total</th><th>Estado</th><th>Firmas</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="o in rows" :key="o.id_orden_compra">
                        <td>{{ o.id_orden_compra }}</td>
                        <td>{{ o.id_documento }}</td>
                        <td>{{ o.fecha }}</td>
                        <td>{{ o.proveedor?.razon_social }}</td>
                        <td>{{ o.total }}</td>
                        <td>{{ o.status }}</td>
                        <td>
                            <span class="badge text-bg-secondary me-1">aut={{ o.firma_autoriza ? 'SI' : 'NO' }}</span>
                            <span class="badge text-bg-secondary">gen={{ o.firma_general ? 'SI' : 'NO' }}</span>
                        </td>
                        <td class="text-end">
                            <Link :href="route('admin.ordenes-compras.show', o.id_orden_compra)" class="btn btn-sm btn-outline-info me-1">Ver</Link>
                            <button type="button" class="btn btn-sm btn-outline-primary me-1" @click="openEdit(o.id_orden_compra)">Editar</button>
                            <button type="button" class="btn btn-sm btn-outline-danger" @click="askDelete(o.id_orden_compra)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <BsModal v-model:show="showForm" :title="modalTitle" size="xl" @close="closeForm">
            <FormFields
                :orden="selected"
                :proveedores="proveedores"
                :departamentos="departamentos"
                :centros="centros"
                :proyectos="proyectos"
                :ivas="ivas"
                :monedas="monedas"
                :productos="productos"
                :unidades="unidades"
                @cancel="closeForm"
                @saved="closeForm"
            />
        </BsModal>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar orden de compra"
            message="¿Eliminar esta orden de compra?"
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
