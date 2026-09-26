<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    iva: { type: Object, default: null },
    embedded: { type: Boolean, default: false },
});
const emit = defineEmits(['cancel', 'saved']);

const editing = computed(() => !!props.iva?.id_iva);
const form = useForm({
    iva: props.iva?.iva ?? 16,
    status: props.iva?.status ?? 1,
});

watch(
    () => props.iva,
    (i) => {
        form.iva = i?.iva ?? 16;
        form.status = i?.status ?? 1;
        form.clearErrors();
    },
);

const submit = () => {
    const opts = {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    };
    if (editing.value) form.put(route('admin.ivas.update', props.iva.id_iva), opts);
    else form.post(route('admin.ivas.store'), opts);
};
</script>

<template>
    <form class="row g-3" @submit.prevent="submit">
        <div class="col-md-4"><label class="form-label">IVA %</label><input v-model="form.iva" type="number" min="0" max="100" class="form-control" required /></div>
        <div class="col-md-4"><label class="form-label">Estado</label><input v-model="form.status" type="number" class="form-control" required /></div>
        <div class="col-12 form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
