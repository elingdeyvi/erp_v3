<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({ moneda: { type: Object, default: null } });
const editing = computed(() => !!props.moneda);
const form = useForm({
    tipo_moneda: props.moneda?.tipo_moneda ?? '',
    nomenglatura: props.moneda?.nomenglatura ?? '',
    status: props.moneda?.status ?? 1,
});
const submit = () => editing.value
    ? form.put(route('admin.monedas.update', props.moneda.id_moneda))
    : form.post(route('admin.monedas.store'));
</script>

<template>
    <Head :title="(editing ? 'Editar' : 'Nueva') + ' moneda'" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">{{ editing ? 'Editar' : 'Nueva' }} moneda</h3></template>
        <div class="card card-body">
            <form class="row g-3" @submit.prevent="submit">
                <div class="col-md-5"><label class="form-label">Tipo</label><input v-model="form.tipo_moneda" class="form-control" required /></div>
                <div class="col-md-3"><label class="form-label">Nomenclatura</label><input v-model="form.nomenglatura" class="form-control" required /></div>
                <div class="col-md-2"><label class="form-label">Status</label><input v-model="form.status" type="number" class="form-control" required /></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
                    <Link :href="route('admin.monedas.index')" class="btn btn-secondary">Cancelar</Link>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
