<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ departamento: { type: Object, default: null } });
const editing = computed(() => !!props.departamento);
const goBack = () => router.visit(route('admin.departamentos.index'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' departamento'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} departamento</h3></template>
        <div class="card card-body">
            <FormFields :departamento="departamento" @cancel="goBack" @saved="goBack" />
        </div>
    </AuthenticatedLayout>
</template>
