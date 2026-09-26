<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    requisicion: { type: Object, default: null },
    departamentos: { type: Array, default: () => [] },
    centros: { type: Array, default: () => [] },
    proyectos: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    unidades: { type: Array, default: () => [] },
});
const emit = defineEmits(['cancel', 'saved']);
const editing = computed(() => !!props.requisicion?.id_requisicion);

const buildDetalles = (requisicion) => {
    const lines = (requisicion?.detalles ?? []).map((d) => ({
        id_producto: d.id_producto,
        producto: d.producto,
        cantidad: d.cantidad,
        id_unidad: d.id_unidad,
        observacion: d.observacion,
    }));
    return lines.length ? lines : [{ id_producto: '', producto: '', cantidad: 1, id_unidad: '', observacion: '' }];
};

const form = useForm({
    fecha: props.requisicion?.fecha ?? new Date().toISOString().slice(0, 10),
    id_departamento: props.requisicion?.id_departamento ?? '',
    id_cc: props.requisicion?.id_cc ?? '',
    id_proyecto: props.requisicion?.id_proyecto ?? '',
    comentarios: props.requisicion?.comentarios ?? '',
    urgencia: props.requisicion?.urgencia ?? 'Media',
    status: props.requisicion?.status ?? 1,
    observacion: props.requisicion?.observacion ?? '',
    detalles: buildDetalles(props.requisicion),
});

watch(
    () => props.requisicion,
    (r) => {
        form.fecha = r?.fecha ?? new Date().toISOString().slice(0, 10);
        form.id_departamento = r?.id_departamento ?? '';
        form.id_cc = r?.id_cc ?? '';
        form.id_proyecto = r?.id_proyecto ?? '';
        form.comentarios = r?.comentarios ?? '';
        form.urgencia = r?.urgencia ?? 'Media';
        form.status = r?.status ?? 1;
        form.observacion = r?.observacion ?? '';
        form.detalles = buildDetalles(r);
        form.clearErrors();
    },
);

const addLine = () => form.detalles.push({ id_producto: '', producto: '', cantidad: 1, id_unidad: '', observacion: '' });
const removeLine = (i) => form.detalles.splice(i, 1);
const onProducto = (line) => {
    const p = props.productos.find((x) => x.id_producto === Number(line.id_producto));
    if (p) {
        line.producto = p.nombre;
        line.id_unidad = p.id_unidad;
    }
};

const submit = () => {
    const opts = { preserveScroll: true, onSuccess: () => emit('saved') };
    if (editing.value) form.put(route('admin.requisiciones.update', props.requisicion.id_requisicion), opts);
    else form.post(route('admin.requisiciones.store'), opts);
};
</script>

<template>
    <form @submit.prevent="submit">
        <div class="row g-3 mb-3">
            <div class="col-md-3"><label class="form-label">Fecha</label><input v-model="form.fecha" type="date" class="form-control" required /></div>
            <div class="col-md-4">
                <label class="form-label">Departamento</label>
                <select v-model="form.id_departamento" class="form-select" required>
                    <option value="">—</option>
                    <option v-for="d in departamentos" :key="d.id_departamento" :value="d.id_departamento">{{ d.departamento }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Centro de costo</label>
                <select v-model="form.id_cc" class="form-select">
                    <option value="">—</option>
                    <option v-for="c in centros" :key="c.id_cc" :value="c.id_cc">{{ c.descripcion || c.centro_costo }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Proyecto</label>
                <select v-model="form.id_proyecto" class="form-select">
                    <option value="">—</option>
                    <option v-for="p in proyectos" :key="p.id_proyecto" :value="p.id_proyecto">{{ p.clave ? `${p.clave} — ` : '' }}{{ p.nombre }}</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Urgencia</label>
                <select v-model="form.urgencia" class="form-select">
                    <option>Alta</option><option>Media</option><option>Baja</option>
                </select>
            </div>
            <div class="col-12"><label class="form-label">Comentarios</label><textarea v-model="form.comentarios" class="form-control" rows="2" /></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0">Partidas</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" @click="addLine">Agregar línea</button>
        </div>
        <div v-for="(line, i) in form.detalles" :key="i" class="row g-2 mb-2">
            <div class="col-md-5">
                <select v-model="line.id_producto" class="form-select" @change="onProducto(line)">
                    <option value="">Producto</option>
                    <option v-for="p in productos" :key="p.id_producto" :value="p.id_producto">{{ p.nombre }}</option>
                </select>
            </div>
            <div class="col-md-2"><input v-model="line.cantidad" type="number" step="0.01" class="form-control" /></div>
            <div class="col-md-4">
                <select v-model="line.id_unidad" class="form-select">
                    <option value="">Unidad</option>
                    <option v-for="u in unidades" :key="u.id_unidad" :value="u.id_unidad">{{ u.unidad }}</option>
                </select>
            </div>
            <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100" @click="removeLine(i)">X</button></div>
        </div>
        <div class="form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
