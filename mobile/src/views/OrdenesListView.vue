<template>
  <div class="page">
    <h1 class="page-title">Órdenes de compra</h1>
    <p class="page-sub">OC vinculadas a requisiciones</p>
    <div class="search-bar">
      <input v-model="search" type="search" placeholder="Buscar folio…" @keyup.enter="load" />
    </div>
    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <div v-else class="stack">
      <RouterLink
        v-for="row in rows"
        :key="row.id_orden_compra"
        class="list-item"
        :to="`/ordenes/${row.id_orden_compra}`"
      >
        <strong>{{ row.folio || `OC #${row.id_orden_compra}` }}</strong>
        <span>{{ row.proveedor?.razon_social || 'Sin proveedor' }} · {{ row.status == 1 ? 'Activa' : 'Cancelada' }}</span>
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

async function load() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await erpApi.ordenes({ search: search.value || undefined })
    rows.value = data?.data?.data || data?.data || []
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>
