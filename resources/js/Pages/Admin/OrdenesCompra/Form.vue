<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps({
    orden: { type: Object, default: null },
    proveedores: { type: Array, default: () => [] },
    departamentos: { type: Array, default: () => [] },
    centros: { type: Array, default: () => [] },
    ivas: { type: Array, default: () => [] },
    monedas: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    unidades: { type: Array, default: () => [] },
});

const goBack = () => router.visit(route('admin.ordenes-compras.index'));
</script>

<template>
    <Head title="Orden de compra" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Orden de compra</h3></template>
        <div class="card card-body">
            <FormFields
                :orden="orden"
                :proveedores="proveedores"
                :departamentos="departamentos"
                :centros="centros"
                :ivas="ivas"
                :monedas="monedas"
                :productos="productos"
                :unidades="unidades"
                @cancel="goBack"
                @saved="goBack"
            />
        </div>
    </AuthenticatedLayout>
</template>
