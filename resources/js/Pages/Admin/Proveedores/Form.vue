<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
const props = defineProps({
    proveedor: { type: Object, default: null },
    monedas: { type: Array, default: () => [] },
});
const editing = computed(() => !!props.proveedor);
const form = useForm({
    razon_social: props.proveedor?.razon_social ?? '',
    alias: props.proveedor?.alias ?? '',
    RFC: props.proveedor?.RFC ?? '',
    tipo_pago: props.proveedor?.tipo_pago ?? 'Contado',
    id_moneda: props.proveedor?.id_moneda ?? '',
    contacto: props.proveedor?.contacto ?? '',
    correo: props.proveedor?.correo ?? '',
    telefono: props.proveedor?.telefono ?? '',
    status: props.proveedor?.status ?? 1,
    calle: props.proveedor?.calle ?? '',
    num_int: props.proveedor?.num_int ?? '',
    num_ext: props.proveedor?.num_ext ?? '',
    colonia: props.proveedor?.colonia ?? '',
    municipio: props.proveedor?.municipio ?? '',
    estado: props.proveedor?.estado ?? '',
    cp: props.proveedor?.cp ?? '',
});
const submit = () => editing.value
    ? form.put(route('admin.proveedores.update', props.proveedor.id_proveedor))
    : form.post(route('admin.proveedores.store'));
</script>
<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' proveedor'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} proveedor</h3></template>
        <div class="card card-body">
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
                <div class="col-md-2"><label class="form-label">No. int</label><input v-model="form.num_int" class="form-control" /></div>
                <div class="col-md-2"><label class="form-label">No. ext</label><input v-model="form.num_ext" class="form-control" /></div>
                <div class="col-md-3"><label class="form-label">CP</label><input v-model="form.cp" class="form-control" /></div>
                <div class="col-md-4"><label class="form-label">Colonia</label><input v-model="form.colonia" class="form-control" /></div>
                <div class="col-md-4"><label class="form-label">Municipio</label><input v-model="form.municipio" class="form-control" /></div>
                <div class="col-md-4"><label class="form-label">Estado</label><input v-model="form.estado" class="form-control" /></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.proveedores.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
