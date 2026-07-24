<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ monedas: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.monedas) ? props.monedas : props.monedas?.data ?? []));
const destroy = (id) => {
    if (confirm('¿Eliminar moneda?')) router.delete(route('admin.monedas.destroy', id));
};
</script>

<template>
    <Head title="Monedas — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Monedas</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.monedas.create')" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus me-1"></i>Nuevo</Link>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>#</th><th>Tipo</th><th>Nomenclatura</th><th>Status</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="row in rows" :key="row.id_moneda">
                            <td>{{ row.id_moneda }}</td>
                            <td>{{ row.tipo_moneda }}</td>
                            <td>{{ row.nomenglatura }}</td>
                            <td>{{ row.status }}</td>
                            <td class="text-end">
                                <Link :href="route('admin.monedas.edit', row.id_moneda)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                                <button class="btn btn-sm btn-outline-danger" @click="destroy(row.id_moneda)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
