<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    proveedor: { type: Object, default: null },
    monedas: { type: Array, default: () => [] },
});
const emit = defineEmits(['cancel', 'saved']);
const editing = computed(() => !!props.proveedor?.id_proveedor);

const blank = () => ({
    razon_social: '',
    alias: '',
    RFC: '',
    tipo_pago: 'Contado',
    id_moneda: '',
    contacto: '',
    correo: '',
    telefono: '',
    status: 1,
    calle: '',
    num_int: '',
    num_ext: '',
    colonia: '',
    municipio: '',
    estado: '',
    cp: '',
});

const form = useForm({
    ...blank(),
    ...Object.fromEntries(Object.keys(blank()).map((k) => [k, props.proveedor?.[k] ?? blank()[k]])),
});

watch(
    () => props.proveedor,
    (p) => {
        const b = blank();
        Object.keys(b).forEach((k) => {
            form[k] = p?.[k] ?? b[k];
        });
        form.clearErrors();
    },
);

const submit = () => {
    const opts = { preserveScroll: true, onSuccess: () => emit('saved') };
    if (editing.value) form.put(route('admin.proveedores.update', props.proveedor.id_proveedor), opts);
    else form.post(route('admin.proveedores.store'), opts);
};
</script>

<template>
    <form class="row g-3" @submit.prevent="submit">
        <div class="col-md-8"><label class="form-label">Razón social</label><input v-model="form.razon_social" class="form-control" required /></div>
        <div class="col-md-4"><label class="form-label">Alias</label><input v-model="form.alias" class="form-control" /></div>
        <div class="col-md-4"><label class="form-label">RFC</label><input v-model="form.RFC" class="form-control" /></div>
        <div class="col-md-4"><label class="form-label">Tipo pago</label><input v-model="form.tipo_pago" class="form-control" /></div>
        <div class="col-md-4">
            <label class="form-label">Moneda</label>
            <select v-model="form.id_moneda" class="form-select">
                <option value="">—</option>
                <option v-for="m in monedas" :key="m.id_moneda" :value="m.id_moneda">{{ m.nomenglatura }}</option>
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">Contacto</label><input v-model="form.contacto" class="form-control" /></div>
        <div class="col-md-4"><label class="form-label">Correo</label><input v-model="form.correo" class="form-control" /></div>
        <div class="col-md-4"><label class="form-label">Teléfono</label><input v-model="form.telefono" class="form-control" /></div>
        <div class="col-md-5"><label class="form-label">Calle</label><input v-model="form.calle" class="form-control" /></div>
        <div class="col-md-2"><label class="form-label">Núm. int</label><input v-model="form.num_int" class="form-control" /></div>
        <div class="col-md-2"><label class="form-label">Núm. ext</label><input v-model="form.num_ext" class="form-control" /></div>
        <div class="col-md-3"><label class="form-label">CP</label><input v-model="form.cp" class="form-control" /></div>
        <div class="col-md-4"><label class="form-label">Colonia</label><input v-model="form.colonia" class="form-control" /></div>
        <div class="col-md-4"><label class="form-label">Municipio</label><input v-model="form.municipio" class="form-control" /></div>
        <div class="col-md-4"><label class="form-label">Estado</label><input v-model="form.estado" class="form-control" /></div>
        <div class="col-12 form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
