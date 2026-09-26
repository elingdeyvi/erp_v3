<template>
  <div class="page">
    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <template v-else-if="item">
      <h1 class="page-title">{{ item.folio || `Venta #${item.id}` }}</h1>
      <p class="page-sub">{{ item.cliente?.name || 'Sin cliente' }}</p>
      <div v-if="message" class="msg-ok">{{ message }}</div>

      <div class="detail-card">
        <div class="detail-row"><span class="k">OC</span><span>{{ item.oc || '—' }}</span></div>
        <div class="detail-row"><span class="k">Fecha</span><span>{{ item.fecha || '—' }}</span></div>
        <div class="detail-row"><span class="k">Producción</span><span>{{ item.enviar_produccion || 'NO' }}</span></div>
        <div class="detail-row"><span class="k">Almacén</span><span>{{ item.enviar_almacen || 'NO' }}</span></div>
        <div class="detail-row"><span class="k">Lab</span><span>{{ item.enviar_laboratorio || 'NO' }}</span></div>
        <div class="detail-row"><span class="k">Logística</span><span>{{ item.enviar_logistica || 'NO' }}</span></div>
        <div class="detail-row"><span class="k">Contabilidad</span><span>{{ item.enviar_contabilidad || 'NO' }}</span></div>
        <div class="detail-row"><span class="k">Finalizado</span><span>{{ item.finalizado || 'NO' }}</span></div>
      </div>

      <div class="actions-row">
        <button v-if="can.enviarProduccion" class="btn btn-primary btn-sm" :disabled="acting" @click="act('enviar-produccion')">Producción</button>
        <button v-if="can.enviarAlmacen" class="btn btn-primary btn-sm" :disabled="acting" @click="act('enviar-almacen')">Almacén</button>
        <button v-if="can.enviarLaboratorio" class="btn btn-primary btn-sm" :disabled="acting" @click="act('enviar-laboratorio')">Lab</button>
        <button v-if="can.enviarLogistica" class="btn btn-primary btn-sm" :disabled="acting" @click="act('enviar-logistica')">Logística</button>
        <button v-if="can.enviarContabilidad" class="btn btn-primary btn-sm" :disabled="acting" @click="act('enviar-contabilidad')">Contabilidad</button>
        <button v-if="can.finalizar" class="btn btn-primary btn-sm" :disabled="acting" @click="act('finalizar')">Finalizar</button>
      </div>

      <h2 class="section">Partidas</h2>
      <div class="stack">
        <div v-for="(d, i) in item.detalles || []" :key="i" class="list-item">
          <strong>{{ d.producto?.nombre || d.name || `Producto #${d.id_producto}` }}</strong>
          <span>Cant: {{ d.cantidad }} {{ d.unidad?.unidad || '' }}</span>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { erpApi } from '@/api/erp'
import { apiErrorMessage } from '@/api/client'
import LoadingState from '@/components/LoadingState.vue'

const props = defineProps({ id: { type: [String, Number], required: true } })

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
    const { data } = await erpApi.venta(props.id)
    item.value = data?.data
    can.value = data?.meta?.can || {}
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function act(action) {
  acting.value = true
  message.value = ''
  try {
    const { data } = await erpApi.ventaAction(props.id, action)
    message.value = data?.message || 'Listo'
    await load()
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
