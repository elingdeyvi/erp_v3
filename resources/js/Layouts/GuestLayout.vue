<script setup>
</script>

<template>
    <div class="login-page">
        <div class="login-box">
            <div class="auth-brand">
                <img src="/branding/logo.png" alt="VERTAB Oil Services" class="auth-logo" />
                <p>ERP — Vertab Oil Services S.A. de C.V.</p>
            </div>
            <div class="card card-outline card-primary shadow">
                <div class="card-body login-card-body">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
