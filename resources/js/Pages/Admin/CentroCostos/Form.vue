<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ centro: { type: Object, default: null } });
const editing = computed(() => !!props.centro);
const goBack = () => router.visit(route('admin.centro-costos.index'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' centro de costo'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} centro de costo</h3></template>
        <div class="card card-body">
            <FormFields :centro="centro" @cancel="goBack" @saved="goBack" />
        </div>
    </AuthenticatedLayout>
</template>
