<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ configs: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.configs) ? props.configs : props.configs?.data ?? []));
const destroy = (id) => {
    if (confirm('¿Eliminar configuración?')) router.delete(route('admin.configuracion.destroy', id));
};
</script>

<template>
    <Head title="Configuración — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Configuración</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.configuracion.create')" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus me-1"></i>Nuevo</Link>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>#</th><th>Clave</th><th>Tipo</th><th>Valor</th><th>Estatus</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="row in rows" :key="row.id_configuracion">
                            <td>{{ row.id_configuracion }}</td>
                            <td>{{ row.clave_config }}</td>
                            <td>{{ row.tipo_config }}</td>
                            <td class="text-truncate" style="max-width: 200px">{{ row.valor }}</td>
                            <td>{{ row.estatus }}</td>
                            <td class="text-end">
                                <Link :href="route('admin.configuracion.edit', row.id_configuracion)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                                <button class="btn btn-sm btn-outline-danger" @click="destroy(row.id_configuracion)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
