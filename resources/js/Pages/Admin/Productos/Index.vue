<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ productos: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.productos) ? props.productos : props.productos?.data ?? []));
const destroy = (id) => { if (confirm('¿Eliminar producto?')) router.delete(route('admin.productos.destroy', id)); };
</script>
<template>
    <Head title="Productos — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Productos</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.productos.create')" class="btn btn-sm btn-primary">Nuevo</Link>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Clave</th><th>Nombre</th><th>Unidad</th><th>Costo</th><th>Status</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="p in rows" :key="p.id_producto">
                            <td>{{ p.clv_producto }}</td>
                            <td>{{ p.nombre }}</td>
                            <td>{{ p.unidad?.unidad }}</td>
                            <td>{{ p.costo }}</td>
                            <td>{{ p.status }}</td>
                            <td class="text-end">
                                <Link :href="route('admin.productos.edit', p.id_producto)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                                <button class="btn btn-sm btn-outline-danger" @click="destroy(p.id_producto)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
