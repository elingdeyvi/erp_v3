<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    config: { type: Object, default: null },
    embedded: { type: Boolean, default: false },
});
const emit = defineEmits(['cancel', 'saved']);

const editing = computed(() => !!props.config?.id_configuracion);
const form = useForm({
    clave_config: props.config?.clave_config ?? '',
    descripcion: props.config?.descripcion ?? '',
    valor: props.config?.valor ?? '',
    tipo_config: props.config?.tipo_config ?? '',
    estatus: props.config?.estatus ?? 'Activo',
});

watch(
    () => props.config,
    (c) => {
        form.clave_config = c?.clave_config ?? '';
        form.descripcion = c?.descripcion ?? '';
        form.valor = c?.valor ?? '';
        form.tipo_config = c?.tipo_config ?? '';
        form.estatus = c?.estatus ?? 'Activo';
        form.clearErrors();
    },
);

const submit = () => {
    const opts = {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    };
    if (editing.value) form.put(route('admin.configuracion.update', props.config.id_configuracion), opts);
    else form.post(route('admin.configuracion.store'), opts);
};
</script>

<template>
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
        <div class="col-12 form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
