<script setup>
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps({
    proyecto: { type: Object, default: null },
    clientes: { type: Array, default: () => [] },
    centros: { type: Array, default: () => [] },
});
const emit = defineEmits(['cancel', 'saved']);
const editing = computed(() => !!props.proyecto?.id_proyecto);

const form = useForm({
    nombre: '',
    clave: '',
    id_cliente: '',
    id_cc: '',
    fecha_inicio: '',
    fecha_fin: '',
    avance_pct: 0,
    ubicacion: '',
    descripcion: '',
    status: 1,
});

watch(
    () => props.proyecto,
    (p) => {
        form.nombre = p?.nombre ?? '';
        form.clave = p?.clave ?? '';
        form.id_cliente = p?.id_cliente ?? '';
        form.id_cc = p?.id_cc ?? '';
        form.fecha_inicio = p?.fecha_inicio ? String(p.fecha_inicio).slice(0, 10) : '';
        form.fecha_fin = p?.fecha_fin ? String(p.fecha_fin).slice(0, 10) : '';
        form.avance_pct = p?.avance_pct ?? 0;
        form.ubicacion = p?.ubicacion ?? '';
        form.descripcion = p?.descripcion ?? '';
        form.status = p?.status ?? 1;
        form.clearErrors();
    },
    { immediate: true },
);

const submit = () => {
    const opts = { preserveScroll: true, onSuccess: () => emit('saved') };
    if (editing.value) form.put(route('admin.proyectos.update', props.proyecto.id_proyecto), opts);
    else form.post(route('admin.proyectos.store'), opts);
};
</script>

<template>
    <form @submit.prevent="submit">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nombre</label>
                <input v-model="form.nombre" class="form-control" required />
            </div>
            <div class="col-md-4">
                <label class="form-label">Clave</label>
                <input v-model="form.clave" class="form-control" />
            </div>
            <div class="col-md-6">
                <label class="form-label">Cliente</label>
                <select v-model="form.id_cliente" class="form-select">
                    <option value="">—</option>
                    <option v-for="c in clientes" :key="c.id_cliente" :value="c.id_cliente">{{ c.name }}</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Centro de costo (opcional)</label>
                <select v-model="form.id_cc" class="form-select">
                    <option value="">—</option>
                    <option v-for="c in centros" :key="c.id_cc" :value="c.id_cc">{{ c.centro_costo || c.clave }}</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Inicio</label>
                <input v-model="form.fecha_inicio" type="date" class="form-control" />
            </div>
            <div class="col-md-4">
                <label class="form-label">Fin</label>
                <input v-model="form.fecha_fin" type="date" class="form-control" />
            </div>
            <div class="col-md-4">
                <label class="form-label">Avance %</label>
                <input v-model="form.avance_pct" type="number" min="0" max="100" step="0.01" class="form-control" />
            </div>
            <div class="col-md-8">
                <label class="form-label">Ubicación</label>
                <input v-model="form.ubicacion" class="form-control" />
            </div>
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <select v-model="form.status" class="form-select">
                    <option :value="1">Activo</option>
                    <option :value="0">Cerrado</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Descripción</label>
                <textarea v-model="form.descripcion" class="form-control" rows="2" />
            </div>
        </div>
        <div class="d-flex gap-2 mt-3 justify-content-end">
            <button type="button" class="btn btn-secondary" @click="emit('cancel')">Cancelar</button>
            <button class="btn btn-primary" :disabled="form.processing">Guardar</button>
        </div>
    </form>
</template>
