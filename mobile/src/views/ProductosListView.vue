<template>
  <div class="page">
    <h1 class="page-title">Productos</h1>
    <p class="page-sub">Catálogo</p>
    <div class="search-bar">
      <input v-model="search" type="search" placeholder="Buscar clave o nombre…" @keyup.enter="load" />
    </div>
    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <div v-else class="stack">
      <div v-for="row in rows" :key="row.id_producto" class="list-item">
        <strong>{{ row.nombre }}</strong>
        <span>{{ row.clv_producto }} · {{ row.departamento || '' }}</span>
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
    const { data } = await erpApi.productos({ search: search.value || undefined })
    rows.value = data?.data?.data || data?.data || []
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>
