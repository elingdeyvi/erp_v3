<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    cliente: { type: Object, default: null },
    embedded: { type: Boolean, default: false },
});
const emit = defineEmits(['cancel', 'saved']);

const editing = computed(() => !!props.cliente?.id_cliente);
const form = useForm({
    name: props.cliente?.name ?? '',
    contacto: props.cliente?.contacto ?? '',
    correo: props.cliente?.correo ?? '',
    direccion: props.cliente?.direccion ?? '',
    telefono: props.cliente?.telefono ?? '',
});

watch(
    () => props.cliente,
    (c) => {
        form.name = c?.name ?? '';
        form.contacto = c?.contacto ?? '';
        form.correo = c?.correo ?? '';
        form.direccion = c?.direccion ?? '';
        form.telefono = c?.telefono ?? '';
        form.clearErrors();
    },
);

const submit = () => {
    const opts = {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    };
    if (editing.value) form.put(route('admin.clientes.update', props.cliente.id_cliente), opts);
    else form.post(route('admin.clientes.store'), opts);
};
</script>

<template>
    <form class="row g-3" @submit.prevent="submit">
        <div class="col-md-6"><label class="form-label">Nombre</label><input v-model="form.name" class="form-control" required /></div>
        <div class="col-md-6"><label class="form-label">Contacto</label><input v-model="form.contacto" class="form-control" /></div>
        <div class="col-md-6"><label class="form-label">Correo</label><input v-model="form.correo" type="email" class="form-control" /></div>
        <div class="col-md-6"><label class="form-label">Teléfono</label><input v-model="form.telefono" class="form-control" /></div>
        <div class="col-12"><label class="form-label">Dirección</label><input v-model="form.direccion" class="form-control" /></div>
        <div class="col-12 form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
