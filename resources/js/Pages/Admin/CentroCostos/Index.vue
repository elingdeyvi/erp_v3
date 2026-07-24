<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ centros: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.centros) ? props.centros : props.centros?.data ?? []));
const destroy = (id) => {
    if (confirm('¿Eliminar centro de costo?')) router.delete(route('admin.centro-costos.destroy', id));
};
</script>

<template>
    <Head title="Centros de costo — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Centros de costo</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.centro-costos.create')" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus me-1"></i>Nuevo</Link>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>#</th><th>Clave</th><th>Nombre</th><th>Status</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="row in rows" :key="row.id_cc">
                            <td>{{ row.id_cc }}</td>
                            <td>{{ row.clave }}</td>
                            <td>{{ row.centro_costo }}</td>
                            <td>{{ row.status }}</td>
                            <td class="text-end">
                                <Link :href="route('admin.centro-costos.edit', row.id_cc)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                                <button class="btn btn-sm btn-outline-danger" @click="destroy(row.id_cc)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
