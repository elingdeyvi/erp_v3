<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    proveedor: { type: Object, default: null },
    monedas: { type: Array, default: () => [] },
});
const editing = computed(() => !!props.proveedor);
const goBack = () => router.visit(route('admin.proveedores.index'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' proveedor'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} proveedor</h3></template>
        <div class="card card-body">
            <FormFields :proveedor="proveedor" :monedas="monedas" @cancel="goBack" @saved="goBack" />
        </div>
    </AuthenticatedLayout>
</template>
