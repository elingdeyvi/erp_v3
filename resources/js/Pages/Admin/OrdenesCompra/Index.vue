<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ ordenes: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.ordenes) ? props.ordenes : props.ordenes?.data ?? []));
const destroy = (id) => { if (confirm('¿Eliminar OC?')) router.delete(route('admin.ordenes-compras.destroy', id)); };
</script>
<template>
    <Head title="Órdenes de compra — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Órdenes de compra</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.ordenes-compras.create')" class="btn btn-sm btn-primary">Nueva</Link>
            </div>
            <table class="table mb-0">
                <thead><tr><th>ID</th><th>Doc</th><th>Fecha</th><th>Proveedor</th><th>Total</th><th>Status</th><th>Firmas</th><th class="text-end">Acciones</th></tr></thead>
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
                            <Link :href="route('admin.ordenes-compras.edit', o.id_orden_compra)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                            <button class="btn btn-sm btn-outline-danger" @click="destroy(o.id_orden_compra)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
</template>
