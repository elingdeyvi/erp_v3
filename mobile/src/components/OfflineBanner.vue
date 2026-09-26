<template>
  <div v-if="!offline.online" class="offline-banner" role="status">
    Sin conexión — algunas acciones no estarán disponibles.
  </div>
</template>

<script setup>
import { useOfflineStore } from '@/stores/offline'
const offline = useOfflineStore()
</script>

<style scoped>
.offline-banner {
  background: #d97706;
  color: #fff;
  text-align: center;
  padding: 8px 12px;
  font-size: 0.82rem;
  font-weight: 600;
}
</style>
