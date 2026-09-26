<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ config: { type: Object, default: null } });
const editing = computed(() => !!props.config);
const goBack = () => router.visit(route('admin.configuracion.index'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nueva') + ' configuración'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nueva' }} configuración</h3></template>
        <div class="card card-body">
            <FormFields :config="config" @cancel="goBack" @saved="goBack" />
        </div>
    </AuthenticatedLayout>
</template>
