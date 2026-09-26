<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps({
    requisicion: { type: Object, default: null },
    departamentos: { type: Array, default: () => [] },
    centros: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    unidades: { type: Array, default: () => [] },
});

const goBack = () => router.visit(route('admin.requisiciones.index'));
</script>

<template>
    <Head title="Requisición" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Requisición</h3></template>
        <div class="card card-body">
            <FormFields
                :requisicion="requisicion"
                :departamentos="departamentos"
                :centros="centros"
                :productos="productos"
                :unidades="unidades"
                @cancel="goBack"
                @saved="goBack"
            />
        </div>
    </AuthenticatedLayout>
</template>
