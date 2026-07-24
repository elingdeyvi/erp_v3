<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ requisiciones: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.requisiciones) ? props.requisiciones : props.requisiciones?.data ?? []));
const destroy = (id) => { if (confirm('¿Eliminar requisición?')) router.delete(route('admin.requisiciones.destroy', id)); };
</script>
<template>
    <Head title="Requisiciones — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Requisiciones</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.requisiciones.create')" class="btn btn-sm btn-primary">Nueva</Link>
            </div>
            <table class="table mb-0">
                <thead><tr><th>ID</th><th>Doc</th><th>Fecha</th><th>Depto</th><th>Urgencia</th><th>Status</th><th>Flags</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="r in rows" :key="r.id_requisicion">
                        <td>{{ r.id_requisicion }}</td>
                        <td>{{ r.id_documento }}</td>
                        <td>{{ r.fecha }}</td>
                        <td>{{ r.departamento?.departamento }}</td>
                        <td>{{ r.urgencia }}</td>
                        <td>{{ r.status }}</td>
                        <td>
                            <span class="badge text-bg-secondary me-1">compra={{ r.enviar_compra }}</span>
                            <span class="badge text-bg-secondary">prod={{ r.autoriza_produccion }}</span>
                        </td>
                        <td class="text-end">
                            <Link :href="route('admin.requisiciones.show', r.id_requisicion)" class="btn btn-sm btn-outline-info me-1">Ver</Link>
                            <Link :href="route('admin.requisiciones.edit', r.id_requisicion)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                            <button class="btn btn-sm btn-outline-danger" @click="destroy(r.id_requisicion)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
</template>
