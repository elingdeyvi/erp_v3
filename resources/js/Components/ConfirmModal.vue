<script setup>
import { watch } from 'vue';
import BsModal from '@/Components/BsModal.vue';

const props = defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: 'Confirmar' },
    message: { type: String, default: '¿Desea continuar?' },
    confirmText: { type: String, default: 'Confirmar' },
    confirmClass: { type: String, default: 'btn-danger' },
    processing: { type: Boolean, default: false },
});

const emit = defineEmits(['close', 'confirm', 'update:show']);

watch(
    () => props.show,
    () => {},
);

const onClose = () => emit('update:show', false);
const onConfirm = () => emit('confirm');
</script>

<template>
    <BsModal :show="show" :title="title" size="sm" @close="onClose" @update:show="(v) => emit('update:show', v)">
        <p class="mb-0">{{ message }}</p>
        <template #footer="{ close }">
            <button type="button" class="btn btn-secondary" :disabled="processing" @click="close">Cancelar</button>
            <button type="button" class="btn" :class="confirmClass" :disabled="processing" @click="onConfirm">
                {{ confirmText }}
            </button>
        </template>
    </BsModal>
</template>
