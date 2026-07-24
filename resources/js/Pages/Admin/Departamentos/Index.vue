<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ departamentos: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.departamentos) ? props.departamentos : props.departamentos?.data ?? []));
const destroy = (id) => { if (confirm('¿Eliminar departamento?')) router.delete(route('admin.departamentos.destroy', id)); };
</script>
<template>
    <Head title="Departamentos — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Departamentos</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.departamentos.create')" class="btn btn-sm btn-primary">Nuevo</Link>
            </div>
            <table class="table mb-0">
                <thead><tr><th>Departamento</th><th>Jefe</th><th>Clave</th><th>Status</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="d in rows" :key="d.id_departamento">
                        <td>{{ d.departamento }}</td>
                        <td>{{ d.jefe_departamento }}</td>
                        <td>{{ d.departamento_general }}</td>
                        <td>{{ d.status }}</td>
                        <td class="text-end">
                            <Link :href="route('admin.departamentos.edit', d.id_departamento)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                            <button class="btn btn-sm btn-outline-danger" @click="destroy(d.id_departamento)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
</template>
