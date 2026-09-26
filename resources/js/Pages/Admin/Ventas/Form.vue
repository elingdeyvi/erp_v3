<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps({
    venta: { type: Object, default: null },
    clientes: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    unidades: { type: Array, default: () => [] },
});

const goBack = () => router.visit(route('admin.ventas.index'));
</script>

<template>
    <Head title="Venta" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Venta</h3></template>
        <div class="card card-body">
            <FormFields
                :venta="venta"
                :clientes="clientes"
                :productos="productos"
                :unidades="unidades"
                @cancel="goBack"
                @saved="goBack"
            />
        </div>
    </AuthenticatedLayout>
</template>
