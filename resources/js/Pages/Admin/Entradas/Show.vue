<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    entrada: { type: Object, required: true },
    canManage: { type: Boolean, default: false },
});

const showConfirm = ref(false);
const deleting = ref(false);

const askDelete = () => { showConfirm.value = true; };
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.entradas.destroy', props.entrada.id_entrada), {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            showConfirm.value = false;
        },
    });
};
</script>
<template>
    <Head :title="`Entrada #${entrada.id_entrada}`" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Entrada #{{ entrada.id_entrada }}</h3></template>
        <div class="mb-3 d-flex gap-2">
            <button v-if="canManage" type="button" class="btn btn-danger btn-sm" @click="askDelete">Eliminar</button>
            <Link :href="route('admin.entradas.index')" class="btn btn-secondary btn-sm">Volver</Link>
        </div>
        <div class="card card-body mb-3 row">
            <div class="col-md-3"><strong>Fecha:</strong> {{ entrada.fecha }}</div>
            <div class="col-md-3"><strong>Folio:</strong> {{ entrada.folio_doc }}</div>
            <div class="col-md-3"><strong>OC:</strong> {{ entrada.orden_compra }}</div>
            <div class="col-md-3"><strong>Moneda:</strong> {{ entrada.moneda?.nomenglatura }}</div>
            <div class="col-md-4"><strong>Recibe:</strong> {{ entrada.recibe }}</div>
            <div class="col-md-4"><strong>Transporta:</strong> {{ entrada.transporta }}</div>
            <div class="col-md-4"><strong>Envía:</strong> {{ entrada.envia }}</div>
            <div class="col-12 mt-2"><strong>Obs:</strong> {{ entrada.observaciones }}</div>
        </div>
        <div class="card">
            <div class="card-header">Partidas</div>
            <table class="table mb-0">
                <thead><tr><th>Producto</th><th>Cantidad</th><th>Proveedor</th></tr></thead>
                <tbody>
                    <tr v-for="d in entrada.detalles" :key="d.id_detalle_ent">
                        <td>{{ d.producto?.nombre }}</td>
                        <td>{{ d.cantidad }}</td>
                        <td>{{ d.proveedor?.razon_social }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar entrada"
            message="¿Eliminar entrada y revertir stock?"
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
