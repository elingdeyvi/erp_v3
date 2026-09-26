<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { Modal } from 'bootstrap';

const props = defineProps({
    show: { type: Boolean, default: false },
    title: { type: String, default: '' },
    size: { type: String, default: 'lg' }, // sm | lg | xl | fullscreen
    staticBackdrop: { type: Boolean, default: true },
});

const emit = defineEmits(['close', 'update:show']);
const root = ref(null);
let instance = null;

const dialogClass = computed(() => {
    if (props.size === 'fullscreen') return 'modal-dialog modal-fullscreen-lg-down modal-xl modal-dialog-scrollable';
    if (props.size === 'sm') return 'modal-dialog modal-sm modal-dialog-scrollable';
    if (props.size === 'xl') return 'modal-dialog modal-xl modal-dialog-scrollable';
    return 'modal-dialog modal-lg modal-dialog-scrollable';
});

onMounted(() => {
    instance = Modal.getOrCreateInstance(root.value, {
        backdrop: props.staticBackdrop ? 'static' : true,
        keyboard: true,
    });
    root.value.addEventListener('hidden.bs.modal', () => {
        emit('update:show', false);
        emit('close');
    });
    if (props.show) instance.show();
});

watch(
    () => props.show,
    (value) => {
        if (!instance) return;
        if (value) instance.show();
        else instance.hide();
    },
);

const close = () => {
    instance?.hide();
};
</script>

<template>
    <div ref="root" class="modal fade" tabindex="-1" aria-hidden="true">
        <div :class="dialogClass">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ title }}</h5>
                    <button type="button" class="btn-close" aria-label="Cerrar" @click="close" />
                </div>
                <div class="modal-body">
                    <slot />
                </div>
                <div v-if="$slots.footer" class="modal-footer">
                    <slot name="footer" :close="close" />
                </div>
            </div>
        </div>
    </div>
</template>
