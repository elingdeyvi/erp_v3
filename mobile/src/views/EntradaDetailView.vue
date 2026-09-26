<template>
  <div class="page">
    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <template v-else-if="item">
      <h1 class="page-title">{{ item.folio_doc || `Entrada #${item.id_entrada}` }}</h1>
      <p class="page-sub">{{ item.fecha }} · {{ item.usuario?.name || '—' }}</p>
      <div v-if="message" class="msg-ok">{{ message }}</div>

      <div class="detail-card">
        <div class="detail-row"><span class="k">OC</span><span>{{ item.orden_compra || '—' }}</span></div>
        <div class="detail-row"><span class="k">Documento</span><span>{{ item.tipo_documento || '—' }}</span></div>
        <div class="detail-row"><span class="k">Recibe</span><span>{{ item.recibe || '—' }}</span></div>
        <div class="detail-row"><span class="k">Envía</span><span>{{ item.envia || '—' }}</span></div>
        <div class="detail-row"><span class="k">Obs.</span><span>{{ item.observaciones || '—' }}</span></div>
      </div>

      <h2 class="section">Partidas</h2>
      <div class="stack">
        <div v-for="(d, i) in item.detalles || []" :key="i" class="list-item">
          <strong>{{ d.producto?.nombre || `#${d.id_producto}` }}</strong>
          <span>Cant: {{ d.cantidad }} · {{ d.proveedor?.razon_social || '' }}</span>
        </div>
      </div>

      <div v-if="can.manage" class="actions-row" style="margin-top: 16px">
        <button class="btn btn-danger" :disabled="acting" @click="onDelete">
          {{ acting ? 'Eliminando…' : 'Eliminar y revertir stock' }}
        </button>
      </div>
    </template>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { erpApi } from '@/api/erp'
import { apiErrorMessage } from '@/api/client'
import LoadingState from '@/components/LoadingState.vue'

const props = defineProps({ id: { type: [String, Number], required: true } })
const router = useRouter()

const item = ref(null)
const can = ref({})
const loading = ref(false)
const acting = ref(false)
const error = ref('')
const message = ref('')

async function load() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await erpApi.entrada(props.id)
    item.value = data?.data
    can.value = data?.meta?.can || {}
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function onDelete() {
  if (!confirm('¿Eliminar entrada y revertir stock?')) return
  acting.value = true
  try {
    const { data } = await erpApi.destroyEntrada(props.id)
    message.value = data?.message || 'Eliminada'
    router.replace({ name: 'entradas' })
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    acting.value = false
  }
}

onMounted(load)
</script>

<style scoped>
.section { font-size: 1rem; margin: 20px 0 10px; }
</style>
