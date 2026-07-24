<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({
    producto: { type: Object, default: null },
    unidades: { type: Array, default: () => [] },
    proveedores: { type: Array, default: () => [] },
    monedas: { type: Array, default: () => [] },
    departamentos: { type: Array, default: () => [] },
});
const editing = computed(() => !!props.producto);
const form = useForm({
    clv_producto: props.producto?.clv_producto ?? '',
    nombre: props.producto?.nombre ?? '',
    id_unidad: props.producto?.id_unidad ?? '',
    id_proveedor: props.producto?.id_proveedor ?? '',
    id_moneda: props.producto?.id_moneda ?? '',
    departamento: props.producto?.departamento ?? '',
    presentacion: props.producto?.presentacion ?? '',
    costo: props.producto?.costo ?? 0,
    p_u: props.producto?.p_u ?? 0,
    status: props.producto?.status ?? 1,
});
const submit = () => editing.value
    ? form.put(route('admin.productos.update', props.producto.id_producto))
    : form.post(route('admin.productos.store'));
</script>
<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' producto'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} producto</h3></template>
        <div class="card card-body">
            <form class="row g-3" @submit.prevent="submit">
                <div class="col-md-4">
                    <label class="form-label">Clave</label>
                    <input v-model="form.clv_producto" class="form-control" :class="{ 'is-invalid': form.errors.clv_producto }" required />
                    <div v-if="form.errors.clv_producto" class="invalid-feedback">{{ form.errors.clv_producto }}</div>
                </div>
                <div class="col-md-8"><label class="form-label">Nombre</label><input v-model="form.nombre" class="form-control" required /></div>
                <div class="col-md-4">
                    <label class="form-label">Unidad</label>
                    <select v-model="form.id_unidad" class="form-select">
                        <option value="">—</option>
                        <option v-for="u in unidades" :key="u.id_unidad" :value="u.id_unidad">{{ u.unidad }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Proveedor</label>
                    <select v-model="form.id_proveedor" class="form-select">
                        <option value="">—</option>
                        <option v-for="p in proveedores" :key="p.id_proveedor" :value="p.id_proveedor">{{ p.razon_social }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Moneda</label>
                    <select v-model="form.id_moneda" class="form-select">
                        <option value="">—</option>
                        <option v-for="m in monedas" :key="m.id_moneda" :value="m.id_moneda">{{ m.nomenglatura }} — {{ m.tipo_moneda }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Departamento</label>
                    <select v-model="form.departamento" class="form-select">
                        <option value="">—</option>
                        <option v-for="d in departamentos" :key="d.id_departamento" :value="String(d.id_departamento)">{{ d.departamento }}</option>
                    </select>
                </div>
                <div class="col-md-4"><label class="form-label">Presentación</label><input v-model="form.presentacion" class="form-control" /></div>
                <div class="col-md-3"><label class="form-label">Costo</label><input v-model="form.costo" type="number" step="0.01" class="form-control" /></div>
                <div class="col-md-3"><label class="form-label">P.U.</label><input v-model="form.p_u" type="number" step="0.01" class="form-control" /></div>
                <div class="col-md-2"><label class="form-label">Status</label><input v-model="form.status" type="number" class="form-control" /></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.productos.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
