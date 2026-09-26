<template>
  <div class="page">
    <h1 class="page-title">Ventas</h1>
    <p class="page-sub">Requerimientos de venta (RS)</p>
    <div class="search-bar">
      <input v-model="search" type="search" placeholder="Buscar folio u OC…" @keyup.enter="load" />
    </div>
    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <div v-else class="stack">
      <RouterLink v-for="row in rows" :key="row.id" class="list-item" :to="`/ventas/${row.id}`">
        <strong>{{ row.folio || `Venta #${row.id}` }}</strong>
        <span>{{ row.cliente?.name || 'Sin cliente' }} · {{ flagLabel(row) }}</span>
      </RouterLink>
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

function flagLabel(row) {
  if (row.finalizado === 'SI') return 'Finalizado'
  if (row.enviar_produccion === 'SI') return 'En producción'
  return row.status == 1 ? 'Activo' : 'Inactivo'
}

async function load() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await erpApi.ventas({ search: search.value || undefined })
    rows.value = data?.data?.data || data?.data || []
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>
