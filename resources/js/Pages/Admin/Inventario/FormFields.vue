<script setup>
import { watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    inventario: { type: Object, default: null },
});
const emit = defineEmits(['cancel', 'saved']);

const form = useForm({
    cantidad: props.inventario?.cantidad ?? 0,
    ubicacion: props.inventario?.ubicacion ?? '',
    status: props.inventario?.status ?? 1,
});

watch(
    () => props.inventario,
    (row) => {
        form.cantidad = row?.cantidad ?? 0;
        form.ubicacion = row?.ubicacion ?? '';
        form.status = row?.status ?? 1;
        form.clearErrors();
    },
);

const submit = () => {
    if (!props.inventario?.id_inventario) return;
    form.put(route('admin.inventario.update', props.inventario.id_inventario), {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    });
};
</script>

<template>
    <div>
        <p class="mb-3">
            <strong>{{ inventario?.producto?.nombre }}</strong>
            <span class="text-muted">({{ inventario?.producto?.clv_producto }})</span>
        </p>
        <form class="row g-3" @submit.prevent="submit">
            <div class="col-md-4"><label class="form-label">Cantidad</label><input v-model="form.cantidad" type="number" step="0.01" min="0" class="form-control" required /></div>
            <div class="col-md-4"><label class="form-label">Ubicación</label><input v-model="form.ubicacion" class="form-control" /></div>
            <div class="col-md-4"><label class="form-label">Estado</label><input v-model="form.status" type="number" class="form-control" required /></div>
            <div class="col-12 form-actions">
                <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
                <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
            </div>
        </form>
    </div>
</template>
