<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ centro: { type: Object, default: null } });
const editing = computed(() => !!props.centro);
const form = useForm({
    centro_costo: props.centro?.centro_costo ?? '',
    clave: props.centro?.clave ?? '',
    descripcion: props.centro?.descripcion ?? '',
    status: props.centro?.status ?? 1,
});
const submit = () => editing.value
    ? form.put(route('admin.centro-costos.update', props.centro.id_cc))
    : form.post(route('admin.centro-costos.store'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' centro de costo'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} centro de costo</h3></template>
        <div class="card card-body">
            <form class="row g-3" @submit.prevent="submit">
                <div class="col-md-6"><label class="form-label">Nombre</label><input v-model="form.centro_costo" class="form-control" required /></div>
                <div class="col-md-3"><label class="form-label">Clave</label><input v-model="form.clave" class="form-control" /></div>
                <div class="col-md-3"><label class="form-label">Status</label><input v-model="form.status" type="number" class="form-control" required /></div>
                <div class="col-12"><label class="form-label">Descripción</label><textarea v-model="form.descripcion" class="form-control" rows="2" /></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.centro-costos.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
