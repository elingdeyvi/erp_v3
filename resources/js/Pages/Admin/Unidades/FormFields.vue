<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    unidad: { type: Object, default: null },
    embedded: { type: Boolean, default: false },
});
const emit = defineEmits(['cancel', 'saved']);

const editing = computed(() => !!props.unidad?.id_unidad);
const form = useForm({
    unidad: props.unidad?.unidad ?? '',
    status: props.unidad?.status ?? 1,
});

watch(
    () => props.unidad,
    (u) => {
        form.unidad = u?.unidad ?? '';
        form.status = u?.status ?? 1;
        form.clearErrors();
    },
);

const submit = () => {
    const opts = {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    };
    if (editing.value) form.put(route('admin.unidades.update', props.unidad.id_unidad), opts);
    else form.post(route('admin.unidades.store'), opts);
};
</script>

<template>
    <form class="row g-3" @submit.prevent="submit">
        <div class="col-md-6"><label class="form-label">Unidad</label><input v-model="form.unidad" class="form-control" required /></div>
        <div class="col-md-3"><label class="form-label">Estado</label><input v-model="form.status" type="number" class="form-control" /></div>
        <div class="col-12 form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
