<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    producto: { type: Object, default: null },
    unidades: { type: Array, default: () => [] },
    proveedores: { type: Array, default: () => [] },
    monedas: { type: Array, default: () => [] },
    departamentos: { type: Array, default: () => [] },
});
const editing = computed(() => !!props.producto);
const goBack = () => router.visit(route('admin.productos.index'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' producto'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} producto</h3></template>
        <div class="card card-body">
            <FormFields
                :producto="producto"
                :unidades="unidades"
                :proveedores="proveedores"
                :monedas="monedas"
                :departamentos="departamentos"
                @cancel="goBack"
                @saved="goBack"
            />
        </div>
    </AuthenticatedLayout>
</template>
