<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    centro: { type: Object, default: null },
    embedded: { type: Boolean, default: false },
});
const emit = defineEmits(['cancel', 'saved']);

const editing = computed(() => !!props.centro?.id_cc);
const form = useForm({
    centro_costo: props.centro?.centro_costo ?? '',
    clave: props.centro?.clave ?? '',
    descripcion: props.centro?.descripcion ?? '',
    status: props.centro?.status ?? 1,
});

watch(
    () => props.centro,
    (c) => {
        form.centro_costo = c?.centro_costo ?? '';
        form.clave = c?.clave ?? '';
        form.descripcion = c?.descripcion ?? '';
        form.status = c?.status ?? 1;
        form.clearErrors();
    },
);

const submit = () => {
    const opts = {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    };
    if (editing.value) form.put(route('admin.centro-costos.update', props.centro.id_cc), opts);
    else form.post(route('admin.centro-costos.store'), opts);
};
</script>

<template>
    <form class="row g-3" @submit.prevent="submit">
        <div class="col-md-6"><label class="form-label">Nombre</label><input v-model="form.centro_costo" class="form-control" required /></div>
        <div class="col-md-3"><label class="form-label">Clave</label><input v-model="form.clave" class="form-control" /></div>
        <div class="col-md-3"><label class="form-label">Estado</label><input v-model="form.status" type="number" class="form-control" required /></div>
        <div class="col-12"><label class="form-label">Descripción</label><textarea v-model="form.descripcion" class="form-control" rows="2" /></div>
        <div class="col-12 form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
