<template>
  <div class="page">
    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <template v-else-if="item">
      <h1 class="page-title">{{ item.folio || `Req #${item.id_requisicion}` }}</h1>
      <p class="page-sub">{{ item.concepto || 'Sin concepto' }}</p>
      <div v-if="message" class="msg-ok">{{ message }}</div>

      <div class="detail-card">
        <div class="detail-row"><span class="k">Estado</span><span>{{ item.status == 1 ? 'Activa' : 'Cancelada' }}</span></div>
        <div class="detail-row"><span class="k">Enviar compra</span><span>{{ item.enviar_compra || 'NO' }}</span></div>
        <div class="detail-row"><span class="k">Aut. producción</span><span>{{ item.autoriza_produccion || 'NO' }}</span></div>
        <div class="detail-row"><span class="k">Firma solicita</span><span>{{ item.firma_solicita ? 'Sí' : 'No' }}</span></div>
      </div>

      <div class="actions-row">
        <button v-if="can.firmarSolicita" class="btn btn-primary btn-sm" :disabled="acting" @click="act('firmar-solicita')">Firmar</button>
        <button v-if="can.enviarCompra" class="btn btn-primary btn-sm" :disabled="acting" @click="act('enviar-compra')">Enviar compra</button>
        <button v-if="can.autorizarProduccion" class="btn btn-primary btn-sm" :disabled="acting" @click="act('autorizar-produccion')">Aut. producción</button>
        <button v-if="can.cancelar" class="btn btn-danger btn-sm" :disabled="acting" @click="act('cancelar')">Cancelar</button>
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
    const { data } = await erpApi.requisicion(props.id)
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
    const { data } = await erpApi.requisicionAction(props.id, action)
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
