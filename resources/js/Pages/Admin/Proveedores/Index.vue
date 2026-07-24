<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ proveedores: { type: [Object, Array], default: () => ({ data: [] }) } });
const rows = computed(() => (Array.isArray(props.proveedores) ? props.proveedores : props.proveedores?.data ?? []));
const destroy = (id) => { if (confirm('¿Eliminar proveedor?')) router.delete(route('admin.proveedores.destroy', id)); };
</script>
<template>
    <Head title="Proveedores — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Proveedores</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.proveedores.create')" class="btn btn-sm btn-primary">Nuevo</Link>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Razón social</th><th>Alias</th><th>RFC</th><th>Contacto</th><th>Status</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="p in rows" :key="p.id_proveedor">
                            <td>{{ p.razon_social }}</td>
                            <td>{{ p.alias }}</td>
                            <td>{{ p.RFC }}</td>
                            <td>{{ p.contacto }}</td>
                            <td>{{ p.status }}</td>
                            <td class="text-end">
                                <Link :href="route('admin.proveedores.edit', p.id_proveedor)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                                <button class="btn btn-sm btn-outline-danger" @click="destroy(p.id_proveedor)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
