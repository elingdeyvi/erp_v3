<template>
  <div class="page">
    <h1 class="page-title">Hola{{ userName ? `, ${userName}` : '' }}</h1>
    <p class="page-sub">Resumen ObraLink</p>

    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <template v-else>
      <div class="stat-grid">
        <div class="stat"><div class="n">{{ d.ventas_activas ?? '—' }}</div><div class="l">Ventas activas</div></div>
        <div class="stat"><div class="n">{{ d.req_activas ?? '—' }}</div><div class="l">Req. activas</div></div>
        <div class="stat"><div class="n">{{ d.oc_activas ?? '—' }}</div><div class="l">OC activas</div></div>
        <div class="stat"><div class="n">{{ d.inventario ?? '—' }}</div><div class="l">Inventario</div></div>
      </div>

      <div class="stack">
        <RouterLink v-if="auth.canAny('ventas.view', 'ventas.manage', 'ventas.*')" class="list-item" to="/ventas">
          <strong>Ventas (RS)</strong>
          <span>{{ d.ventas ?? 0 }} registros · enviar / finalizar</span>
        </RouterLink>
        <RouterLink v-if="auth.canAny('requisiciones.view', 'requisiciones.manage', 'requisiciones.*')" class="list-item" to="/requisiciones">
          <strong>Requisiciones</strong>
          <span>{{ d.requisiciones ?? 0 }} · firmar / enviar compra</span>
        </RouterLink>
        <RouterLink v-if="auth.canAny('ordenes_compras.view', 'ordenes_compras.manage', 'ordenes_compras.*')" class="list-item" to="/ordenes">
          <strong>Órdenes de compra</strong>
          <span>{{ d.ordenes_compras ?? 0 }} · firmar / cancelar</span>
        </RouterLink>
        <RouterLink v-if="auth.canAny('inventario.view', 'inventario.manage')" class="list-item" to="/inventario">
          <strong>Inventario</strong>
          <span>Stock por producto</span>
        </RouterLink>
        <RouterLink v-if="auth.canAny('entradas.view', 'entradas.manage')" class="list-item" to="/entradas">
          <strong>Entradas</strong>
          <span>{{ d.entradas ?? 0 }} · mes: {{ d.entradas_mes ?? 0 }}</span>
        </RouterLink>
        <RouterLink v-if="auth.canAny('salidas.view', 'salidas.manage')" class="list-item" to="/salidas">
          <strong>Salidas</strong>
          <span>{{ d.salidas ?? 0 }} · mes: {{ d.salidas_mes ?? 0 }}</span>
        </RouterLink>
        <RouterLink v-if="auth.canAny('clientes.view', 'clientes.manage', 'clientes.*')" class="list-item" to="/clientes">
          <strong>Clientes</strong>
          <span>{{ d.clientes ?? 0 }} en catálogo</span>
        </RouterLink>
        <RouterLink v-if="auth.canAny('proveedores.view', 'proveedores.manage', 'proveedores.*')" class="list-item" to="/proveedores">
          <strong>Proveedores</strong>
          <span>{{ d.proveedores ?? 0 }} en catálogo</span>
        </RouterLink>
        <RouterLink v-if="auth.canAny('productos.view', 'productos.manage', 'productos.*')" class="list-item" to="/productos">
          <strong>Productos</strong>
          <span>{{ d.productos ?? 0 }} en catálogo</span>
        </RouterLink>
      </div>
    </template>
  </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useOfflineStore } from '@/stores/offline'
import LoadingState from '@/components/LoadingState.vue'

const auth = useAuthStore()
const offline = useOfflineStore()
const loading = ref(false)
const error = ref('')

const userName = computed(() => auth.user?.name?.split(' ')[0] || '')
const d = computed(() => auth.dashboard || {})

onMounted(async () => {
  if (auth.dashboard) return
  loading.value = true
  try {
    await auth.loadBootstrap()
  } catch (e) {
    error.value = offline.friendlyNetworkMessage(e)
  } finally {
    loading.value = false
  }
})
</script>
