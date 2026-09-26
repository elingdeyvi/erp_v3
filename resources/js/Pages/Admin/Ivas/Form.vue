<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ iva: { type: Object, default: null } });
const editing = computed(() => !!props.iva);
const goBack = () => router.visit(route('admin.ivas.index'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' IVA'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} IVA</h3></template>
        <div class="card card-body">
            <FormFields :iva="iva" @cancel="goBack" @saved="goBack" />
        </div>
    </AuthenticatedLayout>
</template>
