<template>
  <div class="page">
    <h1 class="page-title">Inventario</h1>
    <p class="page-sub">Stock por producto</p>
    <div class="search-bar">
      <input v-model="search" type="search" placeholder="Buscar producto…" @keyup.enter="load" />
    </div>
    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <div v-else class="stack">
      <div v-for="row in rows" :key="row.id_inventario" class="list-item">
        <strong>{{ row.producto?.nombre || `Producto #${row.id_producto}` }}</strong>
        <span>{{ row.producto?.clv_producto || '' }} · Cant: {{ row.cantidad }} · {{ row.ubicacion || '—' }}</span>
      </div>
      <p v-if="!rows.length" class="muted">Sin resultados.</p>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { erpApi } from '@/api/erp'
import { apiErrorMessage } from '@/api/client'
import LoadingState from '@/components/LoadingState.vue'

const search = ref('')
const rows = ref([])
const loading = ref(false)
const error = ref('')

async function load() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await erpApi.inventario({ search: search.value || undefined })
    rows.value = data?.data?.data || data?.data || []
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>
