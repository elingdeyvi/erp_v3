<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ config: { type: Object, default: null } });
const editing = computed(() => !!props.config);
const form = useForm({
    clave_config: props.config?.clave_config ?? '',
    descripcion: props.config?.descripcion ?? '',
    valor: props.config?.valor ?? '',
    tipo_config: props.config?.tipo_config ?? '',
    estatus: props.config?.estatus ?? 'Activo',
});
const submit = () => editing.value
    ? form.put(route('admin.configuracion.update', props.config.id_configuracion))
    : form.post(route('admin.configuracion.store'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nueva') + ' configuración'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nueva' }} configuración</h3></template>
        <div class="card card-body">
            <form class="row g-3" @submit.prevent="submit">
                <div class="col-md-6"><label class="form-label">Clave</label><input v-model="form.clave_config" class="form-control" required /></div>
                <div class="col-md-3"><label class="form-label">Tipo</label><input v-model="form.tipo_config" class="form-control" required /></div>
                <div class="col-md-3">
                    <label class="form-label">Estatus</label>
                    <select v-model="form.estatus" class="form-select">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
                <div class="col-12"><label class="form-label">Descripción</label><textarea v-model="form.descripcion" class="form-control" rows="2" /></div>
                <div class="col-12"><label class="form-label">Valor</label><textarea v-model="form.valor" class="form-control" rows="3" required /></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.configuracion.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
