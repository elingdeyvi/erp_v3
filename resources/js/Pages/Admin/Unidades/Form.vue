<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ unidad: { type: Object, default: null } });
const editing = computed(() => !!props.unidad);
const goBack = () => router.visit(route('admin.unidades.index'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nueva') + ' unidad'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nueva' }} unidad</h3></template>
        <div class="card card-body">
            <FormFields :unidad="unidad" @cancel="goBack" @saved="goBack" />
        </div>
    </AuthenticatedLayout>
</template>
