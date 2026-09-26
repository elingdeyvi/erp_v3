<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({ cliente: { type: Object, default: null } });
const editing = computed(() => !!props.cliente);
const goBack = () => router.visit(route('admin.clientes.index'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' cliente'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} cliente</h3></template>
        <div class="card card-body">
            <FormFields :cliente="cliente" @cancel="goBack" @saved="goBack" />
        </div>
    </AuthenticatedLayout>
</template>
