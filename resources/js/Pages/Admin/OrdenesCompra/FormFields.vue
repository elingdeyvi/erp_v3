<script setup>
import { computed, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    orden: { type: Object, default: null },
    proveedores: { type: Array, default: () => [] },
    departamentos: { type: Array, default: () => [] },
    centros: { type: Array, default: () => [] },
    proyectos: { type: Array, default: () => [] },
    ivas: { type: Array, default: () => [] },
    monedas: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    unidades: { type: Array, default: () => [] },
});
const emit = defineEmits(['cancel', 'saved']);
const editing = computed(() => !!props.orden?.id_orden_compra);

const buildDetalles = (orden) => {
    const lines = (orden?.detalles ?? []).map((d) => ({
        id_producto: d.id_producto,
        cantidad: d.cantidad,
        precio_unitario: d.precio_unitario,
        id_unidad: d.id_unidad,
        name: d.name,
    }));
    return lines.length ? lines : [{ id_producto: '', cantidad: 1, precio_unitario: 0, id_unidad: '', name: '' }];
};

const form = useForm({
    fecha: props.orden?.fecha ?? new Date().toISOString().slice(0, 10),
    id_proveedor: props.orden?.id_proveedor ?? '',
    id_departamento: props.orden?.id_departamento ?? '',
    id_cc: props.orden?.id_cc ?? '',
    id_proyecto: props.orden?.id_proyecto ?? '',
    id_iva: props.orden?.id_iva ?? (props.ivas[0]?.id_iva ?? ''),
    id_moneda: props.orden?.id_moneda ?? (props.monedas[0]?.id_moneda ?? ''),
    tipo_pago: props.orden?.tipo_pago ?? 'Contado',
    tiempo_entrega: props.orden?.tiempo_entrega ?? 'inmediato',
    descuento: props.orden?.descuento ?? 0,
    iva_retenido: props.orden?.iva_retenido ?? 0,
    flete: props.orden?.flete ?? 0,
    lugar_entrega: props.orden?.lugar_entrega ?? 'almacen',
    garantia: props.orden?.garantia ?? '',
    observacion: props.orden?.observacion ?? '',
    check_flete: props.orden?.check_flete ?? 'NO',
    status: props.orden?.status ?? 1,
    detalles: buildDetalles(props.orden),
});

watch(
    () => props.orden,
    (o) => {
        form.fecha = o?.fecha ?? new Date().toISOString().slice(0, 10);
        form.id_proveedor = o?.id_proveedor ?? '';
        form.id_departamento = o?.id_departamento ?? '';
        form.id_cc = o?.id_cc ?? '';
        form.id_proyecto = o?.id_proyecto ?? '';
        form.id_iva = o?.id_iva ?? (props.ivas[0]?.id_iva ?? '');
        form.id_moneda = o?.id_moneda ?? (props.monedas[0]?.id_moneda ?? '');
        form.tipo_pago = o?.tipo_pago ?? 'Contado';
        form.tiempo_entrega = o?.tiempo_entrega ?? 'inmediato';
        form.descuento = o?.descuento ?? 0;
        form.iva_retenido = o?.iva_retenido ?? 0;
        form.flete = o?.flete ?? 0;
        form.lugar_entrega = o?.lugar_entrega ?? 'almacen';
        form.garantia = o?.garantia ?? '';
        form.observacion = o?.observacion ?? '';
        form.check_flete = o?.check_flete ?? 'NO';
        form.status = o?.status ?? 1;
        form.detalles = buildDetalles(o);
        form.clearErrors();
    },
);

const addLine = () => form.detalles.push({ id_producto: '', cantidad: 1, precio_unitario: 0, id_unidad: '', name: '' });
const removeLine = (i) => form.detalles.splice(i, 1);
const onProducto = (line) => {
    const p = props.productos.find((x) => x.id_producto === Number(line.id_producto));
    if (p) {
        line.name = p.nombre;
        const u = props.unidades.find((x) => x.id_unidad === p.id_unidad);
        line.id_unidad = u?.unidad ?? '';
        line.precio_unitario = p.costo ?? 0;
    }
};

const submit = () => {
    const opts = { preserveScroll: true, onSuccess: () => emit('saved') };
    if (editing.value) form.put(route('admin.ordenes-compras.update', props.orden.id_orden_compra), opts);
    else form.post(route('admin.ordenes-compras.store'), opts);
};
</script>

<template>
    <form @submit.prevent="submit">
        <div class="row g-3 mb-3">
            <div class="col-md-3"><label class="form-label">Fecha</label><input v-model="form.fecha" type="date" class="form-control" required /></div>
            <div class="col-md-5">
                <label class="form-label">Proveedor</label>
                <select v-model="form.id_proveedor" class="form-select" required>
                    <option value="">—</option>
                    <option v-for="p in proveedores" :key="p.id_proveedor" :value="p.id_proveedor">{{ p.razon_social }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Departamento</label>
                <select v-model="form.id_departamento" class="form-select" required>
                    <option value="">—</option>
                    <option v-for="d in departamentos" :key="d.id_departamento" :value="d.id_departamento">{{ d.departamento }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Proyecto</label>
                <select v-model="form.id_proyecto" class="form-select">
                    <option value="">—</option>
                    <option v-for="p in proyectos" :key="p.id_proyecto" :value="p.id_proyecto">{{ p.clave ? `${p.clave} — ` : '' }}{{ p.nombre }}</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">IVA</label>
                <select v-model="form.id_iva" class="form-select">
                    <option v-for="i in ivas" :key="i.id_iva" :value="i.id_iva">{{ i.iva }}%</option>
                </select>
            </div>
            <div class="col-md-3"><label class="form-label">Tipo pago</label><input v-model="form.tipo_pago" class="form-control" /></div>
            <div class="col-md-3"><label class="form-label">Entrega</label><input v-model="form.tiempo_entrega" class="form-control" /></div>
            <div class="col-md-3"><label class="form-label">Lugar entrega</label><input v-model="form.lugar_entrega" class="form-control" /></div>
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
            <div class="col-md-2"><input v-model="line.cantidad" type="number" step="0.01" class="form-control" placeholder="Cant." /></div>
            <div class="col-md-2"><input v-model="line.precio_unitario" type="number" step="0.01" class="form-control" placeholder="P.U." /></div>
            <div class="col-md-2"><input v-model="line.id_unidad" class="form-control" placeholder="Unidad" /></div>
            <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100" @click="removeLine(i)">X</button></div>
        </div>
        <div class="form-actions">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
