<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ ventas: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.ventas) ? props.ventas : props.ventas?.data ?? []));
const destroy = (id) => { if (confirm('¿Eliminar venta?')) router.delete(route('admin.ventas.destroy', id)); };
</script>
<template>
    <Head title="Ventas — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Ventas (Requerimientos)</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.ventas.create')" class="btn btn-sm btn-primary">Nuevo</Link>
            </div>
            <table class="table mb-0">
                <thead><tr><th>ID</th><th>Folio</th><th>Fecha</th><th>Cliente</th><th>OC</th><th>Status</th><th>Flujo</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="v in rows" :key="v.id">
                        <td>{{ v.id }}</td>
                        <td>{{ v.folio }}</td>
                        <td>{{ v.fecha }}</td>
                        <td>{{ v.cliente?.name }}</td>
                        <td>{{ v.oc }}</td>
                        <td>{{ v.status }}</td>
                        <td>
                            <span class="badge text-bg-secondary me-1">Prod: {{ v.enviar_produccion }}</span>
                            <span class="badge text-bg-secondary">Fin: {{ v.finalizado }}</span>
                        </td>
                        <td class="text-end">
                            <Link :href="route('admin.ventas.show', v.id)" class="btn btn-sm btn-outline-info me-1">Ver</Link>
                            <Link :href="route('admin.ventas.edit', v.id)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                            <button class="btn btn-sm btn-outline-danger" @click="destroy(v.id)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
</template>
