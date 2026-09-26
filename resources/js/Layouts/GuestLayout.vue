<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const empresa = computed(() => page.props.empresa || {});
const logo = computed(() => empresa.value.logo_url || '/branding/logo.png');
const title = computed(() => empresa.value.nombre_largo || empresa.value.nombre_corto || 'ObraLink ERP');
const subtitle = computed(() => empresa.value.nombre_empresa || 'ObraLink Construcciones S.A. de C.V.');
</script>

<template>
    <div class="login-page">
        <div class="login-box">
            <div class="auth-brand">
                <img :src="logo" :alt="title" class="auth-logo" />
                <h1 class="auth-title">{{ title }}</h1>
                <p>{{ subtitle }}</p>
            </div>
            <div class="card card-outline card-primary shadow">
                <div class="card-body login-card-body">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
