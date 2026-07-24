<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({ unidad: { type: Object, default: null } });
const editing = computed(() => !!props.unidad);
const form = useForm({ unidad: props.unidad?.unidad ?? '', status: props.unidad?.status ?? 1 });
const submit = () => editing.value
    ? form.put(route('admin.unidades.update', props.unidad.id_unidad))
    : form.post(route('admin.unidades.store'));
</script>
<template>
    <Head :title="(editing ? 'Editar' : 'Nueva') + ' unidad'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nueva' }} unidad</h3></template>
        <div class="card card-body">
            <form class="row g-3" @submit.prevent="submit">
                <div class="col-md-6"><label class="form-label">Unidad</label><input v-model="form.unidad" class="form-control" required /></div>
                <div class="col-md-3"><label class="form-label">Status</label><input v-model="form.status" type="number" class="form-control" /></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.unidades.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
