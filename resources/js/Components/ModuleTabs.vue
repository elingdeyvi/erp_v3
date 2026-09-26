<script setup>
/**
 * Pestañas horizontales entre módulos hermanos (Operaciones / Almacén / Catálogos).
 */
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    tabs: { type: Array, default: () => [] },
});

const visibleTabs = computed(() => props.tabs.filter((t) => t.show !== false));

const isActive = (names) => {
    const current = route().current();
    const list = Array.isArray(names) ? names : [names];
    return list.some((name) => current === name || current?.startsWith(`${name}.`) || current?.startsWith(name));
};
</script>

<template>
    <ul v-if="visibleTabs.length > 1" class="nav nav-tabs module-tabs mb-3 flex-nowrap overflow-auto">
        <li v-for="tab in visibleTabs" :key="tab.href || tab.route" class="nav-item">
            <Link
                :href="tab.href || route(tab.route)"
                class="nav-link text-nowrap"
                :class="{ active: isActive(tab.match || tab.route) }"
            >
                <i v-if="tab.icon" :class="['me-1', tab.icon]"></i>
                {{ tab.label }}
            </Link>
        </li>
    </ul>
</template>
