<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ departamento: { type: Object, default: null } });
const editing = computed(() => !!props.departamento);
const form = useForm({
    departamento: props.departamento?.departamento ?? '',
    jefe_departamento: props.departamento?.jefe_departamento ?? '',
    departamento_general: props.departamento?.departamento_general ?? '',
    status: props.departamento?.status ?? 1,
});
const submit = () => editing.value
    ? form.put(route('admin.departamentos.update', props.departamento.id_departamento))
    : form.post(route('admin.departamentos.store'));
</script>
<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' departamento'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} departamento</h3></template>
        <div class="card card-body">
            <form class="row g-3" @submit.prevent="submit">
                <div class="col-md-6"><label class="form-label">Departamento</label><input v-model="form.departamento" class="form-control" required /></div>
                <div class="col-md-6"><label class="form-label">Jefe</label><input v-model="form.jefe_departamento" class="form-control" /></div>
                <div class="col-md-6"><label class="form-label">Clave (departamento_general)</label><input v-model="form.departamento_general" class="form-control" /></div>
                <div class="col-md-3"><label class="form-label">Status</label><input v-model="form.status" type="number" class="form-control" /></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.departamentos.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
