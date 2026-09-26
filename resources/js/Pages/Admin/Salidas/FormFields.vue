<script setup>
import { useForm } from '@inertiajs/vue3';

defineProps({
    productos: { type: Array, default: () => [] },
    proyectos: { type: Array, default: () => [] },
});
const emit = defineEmits(['cancel', 'saved']);

const form = useForm({
    fecha: new Date().toISOString().slice(0, 10),
    id_proyecto: '',
    envia: '',
    transporta: '',
    recibe: '',
    observacion: '',
    detalles: [{ id_producto: '', cantidad: 1 }],
});

const addLine = () => form.detalles.push({ id_producto: '', cantidad: 1 });
const removeLine = (i) => form.detalles.splice(i, 1);
const submit = () => {
    form.post(route('admin.salidas.store'), {
        preserveScroll: true,
        onSuccess: () => emit('saved'),
    });
};
</script>

<template>
    <form @submit.prevent="submit">
        <div class="row g-3 mb-3">
            <div class="col-md-3"><label class="form-label">Fecha</label><input v-model="form.fecha" type="date" class="form-control" required /></div>
            <div class="col-md-3">
                <label class="form-label">Proyecto</label>
                <select v-model="form.id_proyecto" class="form-select">
                    <option value="">—</option>
                    <option v-for="p in proyectos" :key="p.id_proyecto" :value="p.id_proyecto">{{ p.clave ? `${p.clave} — ` : '' }}{{ p.nombre }}</option>
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">Envía</label><input v-model="form.envia" class="form-control" /></div>
            <div class="col-md-3"><label class="form-label">Transporta</label><input v-model="form.transporta" class="form-control" /></div>
            <div class="col-md-3"><label class="form-label">Recibe</label><input v-model="form.recibe" class="form-control" /></div>
            <div class="col-12"><label class="form-label">Observación</label><input v-model="form.observacion" class="form-control" /></div>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <h6 class="mb-0">Partidas</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" @click="addLine">Agregar</button>
        </div>
        <div v-for="(line, i) in form.detalles" :key="i" class="row g-2 mb-2">
            <div class="col-md-8">
                <select v-model="line.id_producto" class="form-select" required>
                    <option value="">Producto</option>
                    <option v-for="p in productos" :key="p.id_producto" :value="p.id_producto">{{ p.nombre }}</option>
                </select>
            </div>
            <div class="col-md-3"><input v-model="line.cantidad" type="number" step="0.01" class="form-control" required /></div>
            <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100" @click="removeLine(i)">X</button></div>
        </div>
        <div class="d-flex gap-2 mt-3 justify-content-end">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
