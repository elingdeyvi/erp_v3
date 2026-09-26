<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    departamento: { type: Object, default: null },
    embedded: { type: Boolean, default: false },
});
const emit = defineEmits(['cancel', 'saved']);

const editing = computed(() => !!props.departamento?.id_departamento);
const form = useForm({
    departamento: props.departamento?.departamento ?? '',
    jefe_departamento: props.departamento?.jefe_departamento ?? '',
    departamento_general: props.departamento?.departamento_general ?? '',
    status: props.departamento?.status ?? 1,
});

watch(
    () => props.departamento,
    (d) => {
        form.departamento = d?.departamento ?? '';
        form.jefe_departamento = d?.jefe_departamento ?? '';
        form.departamento_general = d?.departamento_general ?? '';
        form.status = d?.status ?? 1;
        form.clearErrors();
    },
);

const submit = () => {
    const opts = {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    };
    if (editing.value) form.put(route('admin.departamentos.update', props.departamento.id_departamento), opts);
    else form.post(route('admin.departamentos.store'), opts);
};
</script>

<template>
    <form class="row g-3" @submit.prevent="submit">
        <div class="col-md-6"><label class="form-label">Departamento</label><input v-model="form.departamento" class="form-control" required /></div>
        <div class="col-md-6"><label class="form-label">Jefe</label><input v-model="form.jefe_departamento" class="form-control" /></div>
        <div class="col-md-6"><label class="form-label">Clave (departamento_general)</label><input v-model="form.departamento_general" class="form-control" /></div>
        <div class="col-md-3"><label class="form-label">Estado</label><input v-model="form.status" type="number" class="form-control" /></div>
        <div class="col-12 form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
