<template>
  <div class="page">
    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <template v-else-if="item">
      <h1 class="page-title">{{ item.razon_social }}</h1>
      <p class="page-sub">{{ item.alias || 'Sin alias' }}</p>

      <div class="detail-card">
        <div class="detail-row"><span class="k">RFC</span><span>{{ item.RFC || '—' }}</span></div>
        <div class="detail-row"><span class="k">Contacto</span><span>{{ item.contacto || '—' }}</span></div>
        <div class="detail-row"><span class="k">Correo</span><span>{{ item.correo || '—' }}</span></div>
        <div class="detail-row"><span class="k">Teléfono</span><span>{{ item.telefono || '—' }}</span></div>
        <div class="detail-row"><span class="k">Tipo pago</span><span>{{ item.tipo_pago || '—' }}</span></div>
        <div class="detail-row"><span class="k">Moneda</span><span>{{ item.moneda?.nomenglatura || '—' }}</span></div>
        <div class="detail-row">
          <span class="k">Dirección</span>
          <span>{{ [item.calle, item.num_ext, item.colonia, item.municipio].filter(Boolean).join(' ') || '—' }}</span>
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
const loading = ref(false)
const error = ref('')

async function load() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await erpApi.proveedor(props.id)
    item.value = data?.data
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>
