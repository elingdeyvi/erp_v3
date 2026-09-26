<template>
  <div class="shell">
    <OfflineBanner />

    <header class="app-header">
      <button type="button" class="menu-btn" aria-label="Abrir menú" @click="openDrawer">
        <span class="menu-icon" aria-hidden="true" />
      </button>
      <div class="header-text">
        <span class="header-title">{{ pageTitle }}</span>
        <span v-if="userName" class="header-user">{{ userName }}</span>
      </div>
    </header>

    <Teleport to="body">
      <div class="drawer-backdrop" :class="{ visible: drawerOpen }" @click="closeDrawer" />
      <aside class="drawer" :class="{ open: drawerOpen }" aria-label="Menú principal">
        <div class="drawer-head">
          <img class="drawer-logo" src="@/assets/app-icon.png" alt="" width="40" height="40" />
          <div>
            <strong>ObraLink ERP</strong>
            <span class="drawer-sub">Móvil</span>
          </div>
          <button type="button" class="drawer-close" aria-label="Cerrar" @click="closeDrawer">×</button>
        </div>

        <nav class="drawer-nav">
          <RouterLink
            v-for="item in menuItems"
            :key="item.to"
            :to="item.to"
            class="drawer-link"
            :class="{ active: isActive(item.to) }"
            @click="closeDrawer"
          >
            <span>{{ item.label }}</span>
          </RouterLink>
        </nav>

        <div class="drawer-foot">
          <button type="button" class="btn btn-ghost drawer-logout" @click="onLogout">
            Cerrar sesión
          </button>
        </div>
      </aside>
    </Teleport>

    <main class="main-content">
      <router-view />
    </main>
  </div>
</template>

<script setup>
import { computed, onUnmounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import OfflineBanner from '@/components/OfflineBanner.vue'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()
const drawerOpen = ref(false)

const titleMap = {
  '/': 'Inicio',
  '/perfil': 'Mi perfil',
  '/ventas': 'Ventas',
  '/requisiciones': 'Requisiciones',
  '/ordenes': 'Órdenes de compra',
  '/inventario': 'Inventario',
  '/entradas': 'Entradas',
  '/entradas/nueva': 'Nueva entrada',
  '/salidas': 'Salidas',
  '/salidas/nueva': 'Nueva salida',
  '/clientes': 'Clientes',
  '/proveedores': 'Proveedores',
  '/productos': 'Productos',
}

const pageTitle = computed(() => {
  if (route.path.startsWith('/ventas/') && route.path !== '/ventas') return 'Detalle venta'
  if (route.path.startsWith('/requisiciones/') && route.path !== '/requisiciones') return 'Detalle requisición'
  if (route.path.startsWith('/ordenes/') && route.path !== '/ordenes') return 'Detalle OC'
  if (route.path.startsWith('/entradas/') && route.path !== '/entradas/nueva') return 'Detalle entrada'
  if (route.path.startsWith('/salidas/') && route.path !== '/salidas/nueva') return 'Detalle salida'
  if (route.path.startsWith('/proveedores/') && route.path !== '/proveedores') return 'Detalle proveedor'
  return titleMap[route.path] || 'ObraLink ERP'
})

const userName = computed(() => auth.user?.name?.split(' ')[0] || '')

const menuItems = computed(() =>
  [
    { to: '/', label: 'Inicio', show: true },
    { to: '/perfil', label: 'Mi perfil', show: true },
    { to: '/ventas', label: 'Ventas (RS)', show: auth.canAny('ventas.view', 'ventas.manage', 'ventas.*') },
    { to: '/requisiciones', label: 'Requisiciones', show: auth.canAny('requisiciones.view', 'requisiciones.manage', 'requisiciones.*') },
    { to: '/ordenes', label: 'Órdenes de compra', show: auth.canAny('ordenes_compras.view', 'ordenes_compras.manage', 'ordenes_compras.*') },
    { to: '/inventario', label: 'Inventario', show: auth.canAny('inventario.view', 'inventario.manage') },
    { to: '/entradas', label: 'Entradas', show: auth.canAny('entradas.view', 'entradas.manage') },
    { to: '/salidas', label: 'Salidas', show: auth.canAny('salidas.view', 'salidas.manage') },
    { to: '/clientes', label: 'Clientes', show: auth.canAny('clientes.view', 'clientes.manage', 'clientes.*') },
    { to: '/proveedores', label: 'Proveedores', show: auth.canAny('proveedores.view', 'proveedores.manage', 'proveedores.*') },
    { to: '/productos', label: 'Productos', show: auth.canAny('productos.view', 'productos.manage', 'productos.*') },
  ].filter((i) => i.show),
)

function isActive(to) {
  if (to === '/') return route.path === '/'
  return route.path === to || route.path.startsWith(`${to}/`)
}

function openDrawer() {
  drawerOpen.value = true
  document.body.classList.add('drawer-open')
}

function closeDrawer() {
  drawerOpen.value = false
  document.body.classList.remove('drawer-open')
}

async function onLogout() {
  closeDrawer()
  await auth.logout()
  router.replace({ name: 'login' })
}

watch(
  () => route.fullPath,
  () => closeDrawer(),
)

onUnmounted(() => {
  document.body.classList.remove('drawer-open')
})
</script>

<style scoped>
.shell { min-height: 100dvh; display: flex; flex-direction: column; }

.app-header {
  position: sticky;
  top: 0;
  z-index: 20;
  display: flex;
  align-items: center;
  gap: 12px;
  min-height: var(--header-h);
  padding: max(8px, env(safe-area-inset-top, 0px)) 12px 8px;
  background: #fff;
  border-bottom: 1px solid var(--border);
}

.menu-btn {
  width: 44px;
  height: 44px;
  border: none;
  background: transparent;
  display: grid;
  place-items: center;
  border-radius: 10px;
}

.menu-icon,
.menu-icon::before,
.menu-icon::after {
  display: block;
  width: 20px;
  height: 2px;
  background: var(--text);
  border-radius: 2px;
  position: relative;
}
.menu-icon::before,
.menu-icon::after {
  content: '';
  position: absolute;
  left: 0;
}
.menu-icon::before { top: -6px; }
.menu-icon::after { top: 6px; }

.header-text { display: flex; flex-direction: column; min-width: 0; }
.header-title { font-weight: 700; font-size: 1.05rem; }
.header-user { font-size: 0.78rem; color: var(--muted); }

.main-content { flex: 1; }

.drawer-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(15, 23, 42, 0.4);
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.2s;
  z-index: 40;
}
.drawer-backdrop.visible { opacity: 1; pointer-events: auto; }

.drawer {
  position: fixed;
  top: 0;
  left: 0;
  bottom: 0;
  width: min(300px, 86vw);
  background: #fff;
  z-index: 50;
  transform: translateX(-105%);
  transition: transform 0.22s ease;
  display: flex;
  flex-direction: column;
  padding-top: env(safe-area-inset-top, 0px);
}
.drawer.open { transform: translateX(0); }

.drawer-head {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 16px;
  border-bottom: 1px solid var(--border);
}
.drawer-logo { border-radius: 10px; }
.drawer-sub { display: block; font-size: 0.78rem; color: var(--muted); }
.drawer-close {
  margin-left: auto;
  border: none;
  background: transparent;
  font-size: 1.6rem;
  line-height: 1;
  color: var(--muted);
}

.drawer-nav {
  flex: 1;
  overflow-y: auto;
  padding: 10px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.drawer-link {
  display: block;
  padding: 12px 14px;
  border-radius: 10px;
  color: var(--text);
  font-weight: 600;
}
.drawer-link.active {
  background: var(--accent-soft);
  color: var(--accent-dim);
}

.drawer-foot { padding: 12px 16px max(16px, env(safe-area-inset-bottom, 0px)); }
.drawer-logout { width: 100%; }
</style>
