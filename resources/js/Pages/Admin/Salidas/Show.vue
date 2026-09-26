<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    salida: { type: Object, required: true },
    canManage: { type: Boolean, default: false },
});

const showConfirm = ref(false);
const deleting = ref(false);

const askDelete = () => { showConfirm.value = true; };
const confirmDelete = () => {
    deleting.value = true;
    router.delete(route('admin.salidas.destroy', props.salida.id_salida), {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            showConfirm.value = false;
        },
    });
};
</script>
<template>
    <Head :title="`Salida #${salida.id_salida}`" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Salida #{{ salida.id_salida }}</h3></template>
        <div class="mb-3 d-flex gap-2">
            <button v-if="canManage" type="button" class="btn btn-danger btn-sm" @click="askDelete">Eliminar</button>
            <Link :href="route('admin.salidas.index')" class="btn btn-secondary btn-sm">Volver</Link>
        </div>
        <div class="card card-body mb-3 row">
            <div class="col-md-3"><strong>Fecha:</strong> {{ salida.fecha }}</div>
            <div class="col-md-3"><strong>Envía:</strong> {{ salida.envia }}</div>
            <div class="col-md-3"><strong>Transporta:</strong> {{ salida.transporta }}</div>
            <div class="col-md-3"><strong>Recibe:</strong> {{ salida.recibe }}</div>
            <div class="col-12 mt-2"><strong>Obs:</strong> {{ salida.observacion }}</div>
        </div>
        <div class="card">
            <div class="card-header">Partidas</div>
            <table class="table mb-0">
                <thead><tr><th>Producto</th><th>Cantidad</th></tr></thead>
                <tbody>
                    <tr v-for="d in salida.detalles" :key="d.id_detalle_sal">
                        <td>{{ d.producto?.nombre }}</td>
                        <td>{{ d.cantidad }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <ConfirmModal
            v-model:show="showConfirm"
            title="Eliminar salida"
            message="¿Eliminar salida y revertir stock?"
            confirm-text="Eliminar"
            :processing="deleting"
            @confirm="confirmDelete"
        />
    </AuthenticatedLayout>
</template>
