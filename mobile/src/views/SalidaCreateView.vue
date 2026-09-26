<template>
  <div class="page">
    <h1 class="page-title">Nueva salida</h1>
    <p class="page-sub">No permite cantidad mayor al stock</p>

    <LoadingState v-if="loadingMeta" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <form v-else @submit.prevent="onSubmit">
      <div class="field">
        <label>Fecha</label>
        <input v-model="form.fecha" type="date" required />
      </div>
      <div class="field">
        <label>Recibe</label>
        <input v-model="form.recibe" type="text" />
      </div>
      <div class="field">
        <label>Envía</label>
        <input v-model="form.envia" type="text" />
      </div>
      <div class="field">
        <label>Observación</label>
        <textarea v-model="form.observacion" rows="2" />
      </div>

      <h2 class="section">Partidas</h2>
      <div v-for="(line, idx) in form.detalles" :key="idx" class="line-card">
        <div class="field">
          <label>Producto</label>
          <select v-model="line.id_producto" required>
            <option value="">Selecciona…</option>
            <option v-for="p in productos" :key="p.id_producto" :value="p.id_producto">
              {{ p.clv_producto }} — {{ p.nombre }} (stock {{ p.stock }})
            </option>
          </select>
        </div>
        <div class="field">
          <label>Cantidad</label>
          <input v-model.number="line.cantidad" type="number" min="0.01" step="0.01" required />
        </div>
        <button v-if="form.detalles.length > 1" type="button" class="btn btn-ghost btn-sm" @click="removeLine(idx)">
          Quitar línea
        </button>
      </div>

      <button type="button" class="btn btn-ghost" style="margin-bottom: 12px" @click="addLine">
        + Otra partida
      </button>

      <button class="btn btn-primary" type="submit" :disabled="saving">
        {{ saving ? 'Guardando…' : 'Registrar salida' }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { erpApi } from '@/api/erp'
import { apiErrorMessage } from '@/api/client'
import LoadingState from '@/components/LoadingState.vue'

const router = useRouter()
const loadingMeta = ref(true)
const saving = ref(false)
const error = ref('')
const productos = ref([])

const form = reactive({
  fecha: new Date().toISOString().slice(0, 10),
  recibe: '',
  envia: '',
  observacion: '',
  detalles: [{ id_producto: '', cantidad: 1 }],
})

function addLine() {
  form.detalles.push({ id_producto: '', cantidad: 1 })
}

function removeLine(idx) {
  form.detalles.splice(idx, 1)
}

async function loadMeta() {
  loadingMeta.value = true
  error.value = ''
  try {
    const { data } = await erpApi.salidaMeta()
    productos.value = data?.data?.productos || []
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loadingMeta.value = false
  }
}

async function onSubmit() {
  saving.value = true
  error.value = ''
  try {
    const payload = {
      ...form,
      detalles: form.detalles.map((d) => ({
        id_producto: Number(d.id_producto),
        cantidad: Number(d.cantidad),
      })),
    }
    const { data } = await erpApi.storeSalida(payload)
    router.replace({ name: 'salida-detail', params: { id: data?.data?.id_salida } })
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    saving.value = false
  }
}

onMounted(loadMeta)
</script>

<style scoped>
.section { font-size: 1rem; margin: 8px 0 10px; }
.line-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 12px;
  margin-bottom: 10px;
}
</style>
