<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    clientes: { type: [Object, Array], default: () => ({ data: [] }) },
});
const rows = computed(() => (Array.isArray(props.clientes) ? props.clientes : props.clientes?.data ?? []));
const destroy = (id) => {
    if (confirm('¿Eliminar cliente?')) router.delete(route('admin.clientes.destroy', id));
};
</script>

<template>
    <Head title="Clientes — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Clientes</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link :href="route('admin.clientes.create')" class="btn btn-sm btn-primary"><i class="fa-solid fa-plus me-1"></i>Nuevo</Link>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>#</th><th>Nombre</th><th>Contacto</th><th>Correo</th><th>Teléfono</th><th class="text-end">Acciones</th></tr></thead>
                    <tbody>
                        <tr v-for="c in rows" :key="c.id_cliente">
                            <td>{{ c.id_cliente }}</td>
                            <td>{{ c.name }}</td>
                            <td>{{ c.contacto }}</td>
                            <td>{{ c.correo }}</td>
                            <td>{{ c.telefono }}</td>
                            <td class="text-end">
                                <Link :href="route('admin.clientes.edit', c.id_cliente)" class="btn btn-sm btn-outline-primary me-1">Editar</Link>
                                <button class="btn btn-sm btn-outline-danger" @click="destroy(c.id_cliente)">Eliminar</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
