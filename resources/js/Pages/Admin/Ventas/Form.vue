<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    venta: { type: Object, default: null },
    clientes: { type: Array, default: () => [] },
    productos: { type: Array, default: () => [] },
    unidades: { type: Array, default: () => [] },
});
const editing = computed(() => !!props.venta);
const form = useForm({
    fecha: props.venta?.fecha ?? new Date().toISOString().slice(0, 10),
    descripcion: props.venta?.descripcion ?? '',
    id_cliente: props.venta?.id_cliente ?? '',
    observaciones: props.venta?.observaciones ?? '',
    oc: props.venta?.oc ?? '',
    folio: props.venta?.folio ?? '',
    status: props.venta?.status ?? 1,
    detalles: (props.venta?.detalles ?? []).map((d) => ({
        id_producto: d.id_producto,
        cantidad: d.cantidad,
        id_unidad: d.id_unidad,
    })),
});
if (!form.detalles.length) form.detalles.push({ id_producto: '', cantidad: 1, id_unidad: '' });
const addLine = () => form.detalles.push({ id_producto: '', cantidad: 1, id_unidad: '' });
const removeLine = (i) => form.detalles.splice(i, 1);
const onProducto = (line) => {
    const p = props.productos.find((x) => x.id_producto === Number(line.id_producto));
    if (p) line.id_unidad = p.id_unidad;
};
const submit = () => editing.value
    ? form.put(route('admin.ventas.update', props.venta.id))
    : form.post(route('admin.ventas.store'));
</script>
<template>
    <Head :title="(editing ? 'Editar' : 'Nueva') + ' venta'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nueva' }} venta</h3></template>
        <div class="card card-body">
            <form @submit.prevent="submit">
                <div class="row g-3 mb-3">
                    <div class="col-md-3"><label class="form-label">Fecha</label><input v-model="form.fecha" type="date" class="form-control" required /></div>
                    <div class="col-md-3"><label class="form-label">Cliente</label>
                        <select v-model="form.id_cliente" class="form-select" required>
                            <option value="">—</option>
                            <option v-for="c in clientes" :key="c.id_cliente" :value="c.id_cliente">{{ c.name }}</option>
                        </select>
                    </div>
                    <div class="col-md-3"><label class="form-label">Folio</label><input v-model="form.folio" class="form-control" /></div>
                    <div class="col-md-3"><label class="form-label">OC</label><input v-model="form.oc" class="form-control" /></div>
                    <div class="col-12"><label class="form-label">Descripción</label><textarea v-model="form.descripcion" class="form-control" rows="2" /></div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">Partidas</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" @click="addLine">Agregar línea</button>
                </div>
                <div v-for="(line, i) in form.detalles" :key="i" class="row g-2 mb-2">
                    <div class="col-md-6">
                        <select v-model="line.id_producto" class="form-select" @change="onProducto(line)">
                            <option value="">Producto</option>
                            <option v-for="p in productos" :key="p.id_producto" :value="p.id_producto">{{ p.clv_producto }} — {{ p.nombre }}</option>
                        </select>
                    </div>
                    <div class="col-md-2"><input v-model="line.cantidad" type="number" step="0.01" class="form-control" placeholder="Cant." /></div>
                    <div class="col-md-3">
                        <select v-model="line.id_unidad" class="form-select">
                            <option value="">Unidad</option>
                            <option v-for="u in unidades" :key="u.id_unidad" :value="u.id_unidad">{{ u.unidad }}</option>
                        </select>
                    </div>
                    <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100" @click="removeLine(i)">X</button></div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.ventas.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
