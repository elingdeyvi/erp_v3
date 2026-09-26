<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const canManage = computed(() => !!page.props.auth?.user?.can_manage_empresa);
const primary = computed(() => page.props.empresa?.color_primario || '#0d9488');
</script>

<template>
    <li v-if="canManage" class="nav-item">
        <Link
            :href="route('admin.empresa.edit')"
            class="nav-link"
            title="Apariencia y empresa"
        >
            <span class="theme-swatch theme-swatch-current me-1" :style="{ background: primary }" />
            <i class="fa-solid fa-palette d-md-none"></i>
            <span class="d-none d-md-inline">Apariencia</span>
        </Link>
    </li>
</template>
