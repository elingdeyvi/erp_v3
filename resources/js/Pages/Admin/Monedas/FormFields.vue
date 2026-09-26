<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    moneda: { type: Object, default: null },
    embedded: { type: Boolean, default: false },
});
const emit = defineEmits(['cancel', 'saved']);

const editing = computed(() => !!props.moneda?.id_moneda);
const form = useForm({
    tipo_moneda: props.moneda?.tipo_moneda ?? '',
    nomenglatura: props.moneda?.nomenglatura ?? '',
    status: props.moneda?.status ?? 1,
});

watch(
    () => props.moneda,
    (m) => {
        form.tipo_moneda = m?.tipo_moneda ?? '';
        form.nomenglatura = m?.nomenglatura ?? '';
        form.status = m?.status ?? 1;
        form.clearErrors();
    },
);

const submit = () => {
    const opts = {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    };
    if (editing.value) form.put(route('admin.monedas.update', props.moneda.id_moneda), opts);
    else form.post(route('admin.monedas.store'), opts);
};
</script>

<template>
    <form class="row g-3" @submit.prevent="submit">
        <div class="col-md-5"><label class="form-label">Tipo</label><input v-model="form.tipo_moneda" class="form-control" required /></div>
        <div class="col-md-3"><label class="form-label">Nomenclatura</label><input v-model="form.nomenglatura" class="form-control" required /></div>
        <div class="col-md-2"><label class="form-label">Estado</label><input v-model="form.status" type="number" class="form-control" required /></div>
        <div class="col-12 form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
