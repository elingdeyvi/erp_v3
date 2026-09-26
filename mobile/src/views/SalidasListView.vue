<template>
  <div class="page">
    <div class="head-row">
      <div>
        <h1 class="page-title">Salidas</h1>
        <p class="page-sub">Egresos de almacén</p>
      </div>
      <RouterLink v-if="canManage" class="btn btn-primary btn-sm" to="/salidas/nueva">Nueva</RouterLink>
    </div>
    <div class="search-bar">
      <input v-model="search" type="search" placeholder="Buscar obs. o recibe…" @keyup.enter="load" />
    </div>
    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <div v-else class="stack">
      <RouterLink
        v-for="row in rows"
        :key="row.id_salida"
        class="list-item"
        :to="`/salidas/${row.id_salida}`"
      >
        <strong>Salida #{{ row.id_salida }}</strong>
        <span>{{ row.fecha }} · {{ row.recibe || row.usuario?.name || '—' }}</span>
      </RouterLink>
      <p v-if="!rows.length" class="muted">Sin resultados.</p>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { erpApi } from '@/api/erp'
import { apiErrorMessage } from '@/api/client'
import { useAuthStore } from '@/stores/auth'
import LoadingState from '@/components/LoadingState.vue'

const auth = useAuthStore()
const canManage = computed(() => auth.can('salidas.manage'))
const search = ref('')
const rows = ref([])
const loading = ref(false)
const error = ref('')

async function load() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await erpApi.salidas({ search: search.value || undefined })
    rows.value = data?.data?.data || data?.data || []
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>

<style scoped>
.head-row {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 12px;
}
</style>
