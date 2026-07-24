<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
defineProps({
    productos: { type: Array, default: () => [] },
    proveedores: { type: Array, default: () => [] },
    monedas: { type: Array, default: () => [] },
});
const form = useForm({
    fecha: new Date().toISOString().slice(0, 10),
    orden_compra: '',
    tipo_documento: 'Factura',
    folio_doc: '',
    id_moneda: '',
    observaciones: '',
    recibe: '',
    transporta: '',
    envia: '',
    detalles: [{ id_producto: '', cantidad: 1, id_proveedor: '' }],
});
const addLine = () => form.detalles.push({ id_producto: '', cantidad: 1, id_proveedor: '' });
const removeLine = (i) => form.detalles.splice(i, 1);
const submit = () => form.post(route('admin.entradas.store'));
</script>
<template>
    <Head title="Nueva entrada" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Nueva entrada</h3></template>
        <div class="card card-body">
            <form @submit.prevent="submit">
                <div class="row g-3 mb-3">
                    <div class="col-md-3"><label class="form-label">Fecha</label><input v-model="form.fecha" type="date" class="form-control" required /></div>
                    <div class="col-md-3"><label class="form-label">Folio doc</label><input v-model="form.folio_doc" class="form-control" /></div>
                    <div class="col-md-3"><label class="form-label">OC</label><input v-model="form.orden_compra" class="form-control" /></div>
                    <div class="col-md-3"><label class="form-label">Tipo doc</label><input v-model="form.tipo_documento" class="form-control" /></div>
                    <div class="col-md-4"><label class="form-label">Recibe</label><input v-model="form.recibe" class="form-control" /></div>
                    <div class="col-md-4"><label class="form-label">Transporta</label><input v-model="form.transporta" class="form-control" /></div>
                    <div class="col-md-4"><label class="form-label">Envía</label><input v-model="form.envia" class="form-control" /></div>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <h5 class="mb-0">Partidas</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary" @click="addLine">Agregar</button>
                </div>
                <div v-for="(line, i) in form.detalles" :key="i" class="row g-2 mb-2">
                    <div class="col-md-6">
                        <select v-model="line.id_producto" class="form-select" required>
                            <option value="">Producto</option>
                            <option v-for="p in productos" :key="p.id_producto" :value="p.id_producto">{{ p.nombre }}</option>
                        </select>
                    </div>
                    <div class="col-md-2"><input v-model="line.cantidad" type="number" step="0.01" class="form-control" required /></div>
                    <div class="col-md-3">
                        <select v-model="line.id_proveedor" class="form-select">
                            <option value="">Proveedor</option>
                            <option v-for="p in proveedores" :key="p.id_proveedor" :value="p.id_proveedor">{{ p.razon_social }}</option>
                        </select>
                    </div>
                    <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100" @click="removeLine(i)">X</button></div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.entradas.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
