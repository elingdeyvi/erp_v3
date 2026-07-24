<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ ivas: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.ivas) ? props.ivas : props.ivas?.data ?? []));
const destroy = (id) => {
    if (confirm('¿Eliminar IVA?')) router.delete(route('admin.ivas.destroy', id));
};
</script>

<template>
    <Head title="IVAs — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">IVAs</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.ivas.create')" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus me-1"></i>Nuevo</Link>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>#</th><th>IVA %</th><th>Status</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="row in rows" :key="row.id_iva">
                            <td>{{ row.id_iva }}</td>
                            <td>{{ row.iva }}%</td>
                            <td>{{ row.status }}</td>
                            <td class="text-end">
                                <Link :href="route('admin.ivas.edit', row.id_iva)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                                <button class="btn btn-sm btn-outline-danger" @click="destroy(row.id_iva)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
