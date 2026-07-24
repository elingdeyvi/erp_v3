<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ iva: { type: Object, default: null } });
const editing = computed(() => !!props.iva);
const form = useForm({
    iva: props.iva?.iva ?? 16,
    status: props.iva?.status ?? 1,
});
const submit = () => editing.value
    ? form.put(route('admin.ivas.update', props.iva.id_iva))
    : form.post(route('admin.ivas.store'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' IVA'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} IVA</h3></template>
        <div class="card card-body">
            <form class="row g-3" @submit.prevent="submit">
                <div class="col-md-4"><label class="form-label">IVA %</label><input v-model="form.iva" type="number" min="0" max="100" class="form-control" required /></div>
                <div class="col-md-4"><label class="form-label">Status</label><input v-model="form.status" type="number" class="form-control" required /></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.ivas.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
