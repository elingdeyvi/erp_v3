<template>
  <div class="page">
    <h1 class="page-title">Requisiciones</h1>
    <p class="page-sub">Solicitudes internas</p>
    <div class="search-bar">
      <input v-model="search" type="search" placeholder="Buscar folio o concepto…" @keyup.enter="load" />
    </div>
    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <div v-else class="stack">
      <RouterLink
        v-for="row in rows"
        :key="row.id_requisicion"
        class="list-item"
        :to="`/requisiciones/${row.id_requisicion}`"
      >
        <strong>{{ row.folio || `Req #${row.id_requisicion}` }}</strong>
        <span>{{ row.concepto || 'Sin concepto' }} · {{ row.status == 1 ? 'Activa' : 'Cancelada' }}</span>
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
    const { data } = await erpApi.requisiciones({ search: search.value || undefined })
    rows.value = data?.data?.data || data?.data || []
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>
