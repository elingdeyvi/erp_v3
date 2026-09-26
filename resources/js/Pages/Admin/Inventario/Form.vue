<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ inventario: { type: Object, required: true } });
const form = useForm({
    cantidad: props.inventario.cantidad ?? 0,
    ubicacion: props.inventario.ubicacion ?? '',
    status: props.inventario.status ?? 1,
});
const submit = () => form.put(route('admin.inventario.update', props.inventario.id_inventario));
</script>
<template>
    <Head title="Editar inventario" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Editar inventario</h3></template>
        <div class="card card-body">
            <p class="mb-3"><strong>{{ inventario.producto?.nombre }}</strong> ({{ inventario.producto?.clv_producto }})</p>
            <form class="row g-3" @submit.prevent="submit">
                <div class="col-md-4"><label class="form-label">Cantidad</label><input v-model="form.cantidad" type="number" step="0.01" min="0" class="form-control" required /></div>
                <div class="col-md-4"><label class="form-label">Ubicación</label><input v-model="form.ubicacion" class="form-control" /></div>
                <div class="col-md-4"><label class="form-label">Estado</label><input v-model="form.status" type="number" class="form-control" required /></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.inventario.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
