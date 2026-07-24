<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({
    entradas: { type: [Object, Array], default: () => ({ data: [] }) },
    canManage: { type: Boolean, default: false },
});
const rows = computed(() => (Array.isArray(props.entradas) ? props.entradas : props.entradas?.data ?? []));
const destroy = (id) => {
    if (confirm('¿Eliminar entrada y revertir stock?')) router.delete(route('admin.entradas.destroy', id));
};
</script>
<template>
    <Head title="Entradas — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Entradas de almacén</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link v-if="canManage" :href="route('admin.entradas.create')" class="btn btn-sm btn-primary">Nueva</Link>
            </div>
            <table class="table mb-0">
                <thead><tr><th>ID</th><th>Fecha</th><th>Folio</th><th>OC</th><th>Recibe</th><th>Usuario</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="e in rows" :key="e.id_entrada">
                        <td>{{ e.id_entrada }}</td>
                        <td>{{ e.fecha }}</td>
                        <td>{{ e.folio_doc }}</td>
                        <td>{{ e.orden_compra }}</td>
                        <td>{{ e.recibe }}</td>
                        <td>{{ e.usuario?.name }}</td>
                        <td class="text-end">
                            <Link :href="route('admin.entradas.show', e.id_entrada)" class="btn btn-sm btn-outline-secondary me-1">Ver</Link>
                            <button v-if="canManage" class="btn btn-sm btn-outline-danger" @click="destroy(e.id_entrada)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
</template>
