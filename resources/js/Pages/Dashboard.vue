<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: { type: Object, default: () => ({}) },
});

const cards = [
    { key: 'clientes', label: 'Clientes', icon: 'fa-building', color: 'primary' },
    { key: 'productos', label: 'Productos', icon: 'fa-box', color: 'success' },
    { key: 'proveedores', label: 'Proveedores', icon: 'fa-truck', color: 'info' },
    { key: 'ventas', label: 'Ventas (RS)', icon: 'fa-file-invoice-dollar', color: 'warning' },
    { key: 'requisiciones', label: 'Requisiciones', icon: 'fa-clipboard-list', color: 'danger' },
    { key: 'ordenes_compras', label: 'Órdenes compra', icon: 'fa-cart-shopping', color: 'secondary' },
    { key: 'inventario', label: 'Inventario', icon: 'fa-warehouse', color: 'primary' },
    { key: 'entradas', label: 'Entradas', icon: 'fa-arrow-down', color: 'success' },
    { key: 'salidas', label: 'Salidas', icon: 'fa-arrow-up', color: 'info' },
];
</script>

<template>
    <Head title="Dashboard — VERTAB ERP" />
    <AuthenticatedLayout>
        <template #header><h3 class="mb-0">Dashboard</h3></template>
        <template #breadcrumb>
            <li class="breadcrumb-item"><Link :href="route('dashboard')">Home</Link></li>
            <li class="breadcrumb-item active">Dashboard</li>
        </template>

        <div class="row">
            <div v-for="card in cards" :key="card.key" class="col-lg-4 col-md-6">
                <div class="small-box" :class="`text-bg-${card.color}`">
                    <div class="inner">
                        <h3>{{ stats[card.key] ?? 0 }}</h3>
                        <p>{{ card.label }}</p>
                    </div>
                    <div class="icon"><i class="fa-solid" :class="card.icon"></i></div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
