<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ cliente: { type: Object, default: null } });
const editing = computed(() => !!props.cliente);
const form = useForm({
    name: props.cliente?.name ?? '',
    contacto: props.cliente?.contacto ?? '',
    correo: props.cliente?.correo ?? '',
    direccion: props.cliente?.direccion ?? '',
    telefono: props.cliente?.telefono ?? '',
});
const submit = () => {
    if (editing.value) form.put(route('admin.clientes.update', props.cliente.id_cliente));
    else form.post(route('admin.clientes.store'));
};
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nuevo') + ' cliente'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nuevo' }} cliente</h3></template>
        <div class="card">
            <div class="card-body">
                <form @submit.prevent="submit" class="row g-3">
                    <div class="col-md-6"><label class="form-label">Nombre</label><input v-model="form.name" class="form-control" required /></div>
                    <div class="col-md-6"><label class="form-label">Contacto</label><input v-model="form.contacto" class="form-control" /></div>
                    <div class="col-md-6"><label class="form-label">Correo</label><input v-model="form.correo" type="email" class="form-control" /></div>
                    <div class="col-md-6"><label class="form-label">Teléfono</label><input v-model="form.telefono" class="form-control" /></div>
                    <div class="col-12"><label class="form-label">Dirección</label><input v-model="form.direccion" class="form-control" /></div>
                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                        <Link :href="route('admin.clientes.index')" class="btn btn-secondary">Cancelar</Link>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
