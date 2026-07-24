<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({
    inventario: { type: [Object, Array], default: () => ({ data: [] }) },
    canManage: { type: Boolean, default: false },
});
const rows = computed(() => (Array.isArray(props.inventario) ? props.inventario : props.inventario?.data ?? []));
</script>
<template>
    <Head title="Inventario — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Inventario</h3></template>
        <div class="card">
            <table class="table mb-0">
                <thead><tr><th>Producto</th><th>Clave</th><th>Cantidad</th><th>Ubicación</th><th>Unidad</th><th>Status</th><th v-if="canManage" class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <tr v-for="i in rows" :key="i.id_inventario">
                        <td>{{ i.producto?.nombre }}</td>
                        <td>{{ i.producto?.clv_producto }}</td>
                        <td>{{ i.cantidad }}</td>
                        <td>{{ i.ubicacion }}</td>
                        <td>{{ i.producto?.unidad?.unidad }}</td>
                        <td>{{ i.status }}</td>
                        <td v-if="canManage" class="text-end">
                            <Link :href="route('admin.inventario.edit', i.id_inventario)" class="btn btn-sm btn-outline-primary">Editar</Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AuthenticatedLayout>
</template>
