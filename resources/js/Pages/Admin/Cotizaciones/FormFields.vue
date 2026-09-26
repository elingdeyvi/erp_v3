<script setup>
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps({
    cotizacion: { type: Object, default: null },
    proveedores: { type: Array, default: () => [] },
    proyectos: { type: Array, default: () => [] },
    requisiciones: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    ivas: { type: Array, default: () => [] },
    monedas: { type: Array, default: () => [] },
});
const emit = defineEmits(['cancel', 'saved']);
const editing = computed(() => !!props.cotizacion?.id_cotizacion);

const emptyLine = () => ({ id_producto: '', cantidad: 1, precio_unitario: 0, id_unidad: '', name: '' });

const form = useForm({
    id_proveedor: '',
    id_proyecto: '',
    id_requisicion: '',
    fecha: new Date().toISOString().slice(0, 10),
    vigencia: '',
    id_iva: '',
    id_moneda: '',
    status: 1,
    observacion: '',
    detalles: [emptyLine()],
});

watch(
    () => props.cotizacion,
    (c) => {
        form.id_proveedor = c?.id_proveedor ?? '';
        form.id_proyecto = c?.id_proyecto ?? '';
        form.id_requisicion = c?.id_requisicion ?? '';
        form.fecha = c?.fecha ? String(c.fecha).slice(0, 10) : new Date().toISOString().slice(0, 10);
        form.vigencia = c?.vigencia ? String(c.vigencia).slice(0, 10) : '';
        form.id_iva = c?.id_iva ?? '';
        form.id_moneda = c?.id_moneda ?? '';
        form.status = c?.status ?? 1;
        form.observacion = c?.observacion ?? '';
        form.detalles = (c?.detalles?.length ? c.detalles : [emptyLine()]).map((d) => ({
            id_producto: d.id_producto ?? '',
            cantidad: d.cantidad ?? 1,
            precio_unitario: d.precio_unitario ?? 0,
            id_unidad: d.id_unidad ?? '',
            name: d.name ?? '',
        }));
        form.clearErrors();
    },
    { immediate: true },
);

const addLine = () => form.detalles.push(emptyLine());
const removeLine = (i) => form.detalles.splice(i, 1);

const submit = () => {
    const opts = { preserveScroll: true, onSuccess: () => emit('saved') };
    if (editing.value) form.put(route('admin.cotizaciones.update', props.cotizacion.id_cotizacion), opts);
    else form.post(route('admin.cotizaciones.store'), opts);
};
</script>

<template>
    <form @submit.prevent="submit">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Proveedor</label>
                <select v-model="form.id_proveedor" class="form-select" required>
                    <option value="">—</option>
                    <option v-for="p in proveedores" :key="p.id_proveedor" :value="p.id_proveedor">{{ p.razon_social }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Proyecto</label>
                <select v-model="form.id_proyecto" class="form-select">
                    <option value="">—</option>
                    <option v-for="p in proyectos" :key="p.id_proyecto" :value="p.id_proyecto">{{ p.clave ? `${p.clave} — ` : '' }}{{ p.nombre }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Requisición</label>
                <select v-model="form.id_requisicion" class="form-select">
                    <option value="">—</option>
                    <option v-for="r in requisiciones" :key="r.id_requisicion" :value="r.id_requisicion">#{{ r.id_requisicion }} — {{ String(r.fecha || '').slice(0, 10) }}</option>
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">Fecha</label><input v-model="form.fecha" type="date" class="form-control" required /></div>
            <div class="col-md-3"><label class="form-label">Vigencia</label><input v-model="form.vigencia" type="date" class="form-control" /></div>
            <div class="col-md-3">
                <label class="form-label">IVA</label>
                <select v-model="form.id_iva" class="form-select">
                    <option value="">—</option>
                    <option v-for="i in ivas" :key="i.id_iva" :value="i.id_iva">{{ i.descripcion || i.iva }}%</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Moneda</label>
                <select v-model="form.id_moneda" class="form-select">
                    <option value="">—</option>
                    <option v-for="m in monedas" :key="m.id_moneda" :value="m.id_moneda">{{ m.nomenglatura || m.nombre }}</option>
                </select>
            </div>
            <div class="col-12"><label class="form-label">Observación</label><input v-model="form.observacion" class="form-control" /></div>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <h6 class="mb-0">Partidas</h6>
            <button type="button" class="btn btn-sm btn-outline-primary" @click="addLine">Agregar</button>
        </div>
        <div v-for="(line, i) in form.detalles" :key="i" class="row g-2 mb-2">
            <div class="col-md-5">
                <select v-model="line.id_producto" class="form-select" required>
                    <option value="">Producto</option>
                    <option v-for="p in productos" :key="p.id_producto" :value="p.id_producto">{{ p.nombre }}</option>
                </select>
            </div>
            <div class="col-md-2"><input v-model="line.cantidad" type="number" step="0.01" min="0.01" class="form-control" required placeholder="Cant." /></div>
            <div class="col-md-3"><input v-model="line.precio_unitario" type="number" step="0.0001" min="0" class="form-control" required placeholder="P. unit." /></div>
            <div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100" @click="removeLine(i)">X</button></div>
        </div>
        <div class="d-flex gap-2 mt-3 justify-content-end">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
