<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFields from './FormFields.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ moneda: { type: Object, default: null } });
const editing = computed(() => !!props.moneda);
const goBack = () => router.visit(route('admin.monedas.index'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nueva') + ' moneda'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nueva' }} moneda</h3></template>
        <div class="card card-body">
            <FormFields :moneda="moneda" @cancel="goBack" @saved="goBack" />
        </div>
    </AuthenticatedLayout>
</template>
