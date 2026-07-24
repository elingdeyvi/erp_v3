<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ unidades: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.unidades) ? props.unidades : props.unidades?.data ?? []));
const destroy = (id) => { if (confirm('¿Eliminar unidad?')) router.delete(route('admin.unidades.destroy', id)); };
</script>
<template>
    <Head title="Unidades — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Unidades</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.unidades.create')" class="btn btn-sm btn-primary">Nuevo</Link>
            </div>
            <table class="table mb-0">
                <thead><tr><th>ID</th><th>Unidad</th><th>Status</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="u in rows" :key="u.id_unidad">
                        <td>{{ u.id_unidad }}</td>
                        <td>{{ u.unidad }}</td>
                        <td>{{ u.status }}</td>
                        <td class="text-end">
                            <Link :href="route('admin.unidades.edit', u.id_unidad)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                            <button class="btn btn-sm btn-outline-danger" @click="destroy(u.id_unidad)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
</template>
