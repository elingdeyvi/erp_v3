<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({
    salidas: { type: [Object, Array], default: () => ({ data: [] }) },
    canManage: { type: Boolean, default: false },
});
const rows = computed(() => (Array.isArray(props.salidas) ? props.salidas : props.salidas?.data ?? []));
const destroy = (id) => {
    if (confirm('¿Eliminar salida y revertir stock?')) router.delete(route('admin.salidas.destroy', id));
};
</script>
<template>
    <Head title="Salidas — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Salidas de almacén</h3></template>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h3 class="card-title mb-0">Listado</h3>
                <Link v-if="canManage" :href="route('admin.salidas.create')" class="btn btn-sm btn-primary">Nueva</Link>
            </div>
            <table class="table mb-0">
                <thead><tr><th>ID</th><th>Fecha</th><th>Envía</th><th>Recibe</th><th>Usuario</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="s in rows" :key="s.id_salida">
                        <td>{{ s.id_salida }}</td>
                        <td>{{ s.fecha }}</td>
                        <td>{{ s.envia }}</td>
                        <td>{{ s.recibe }}</td>
                        <td>{{ s.usuario?.name }}</td>
                        <td class="text-end">
                            <Link :href="route('admin.salidas.show', s.id_salida)" class="btn btn-sm btn-outline-secondary me-1">Ver</Link>
                            <button v-if="canManage" class="btn btn-sm btn-outline-danger" @click="destroy(s.id_salida)">Eliminar</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
</template>
