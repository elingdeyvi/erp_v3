import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const routes = [
  {
    path: '/login',
    name: 'login',
    component: () => import('@/views/LoginView.vue'),
    meta: { guest: true },
  },
  {
    path: '/',
    component: () => import('@/components/AppShell.vue'),
    meta: { auth: true },
    children: [
      { path: '', name: 'home', component: () => import('@/views/HomeView.vue') },
      {
        path: 'perfil',
        name: 'perfil',
        component: () => import('@/views/ProfileView.vue'),
      },
      {
        path: 'ventas',
        name: 'ventas',
        component: () => import('@/views/VentasListView.vue'),
        meta: { permissionAny: ['ventas.view', 'ventas.manage', 'ventas.*'] },
      },
      {
        path: 'ventas/:id',
        name: 'venta-detail',
        component: () => import('@/views/VentaDetailView.vue'),
        props: true,
        meta: { permissionAny: ['ventas.view', 'ventas.manage', 'ventas.*'] },
      },
      {
        path: 'requisiciones',
        name: 'requisiciones',
        component: () => import('@/views/RequisicionesListView.vue'),
        meta: { permissionAny: ['requisiciones.view', 'requisiciones.manage', 'requisiciones.*'] },
      },
      {
        path: 'requisiciones/:id',
        name: 'requisicion-detail',
        component: () => import('@/views/RequisicionDetailView.vue'),
        props: true,
        meta: { permissionAny: ['requisiciones.view', 'requisiciones.manage', 'requisiciones.*'] },
      },
      {
        path: 'ordenes',
        name: 'ordenes',
        component: () => import('@/views/OrdenesListView.vue'),
        meta: { permissionAny: ['ordenes_compras.view', 'ordenes_compras.manage', 'ordenes_compras.*'] },
      },
      {
        path: 'ordenes/:id',
        name: 'orden-detail',
        component: () => import('@/views/OrdenDetailView.vue'),
        props: true,
        meta: { permissionAny: ['ordenes_compras.view', 'ordenes_compras.manage', 'ordenes_compras.*'] },
      },
      {
        path: 'inventario',
        name: 'inventario',
        component: () => import('@/views/InventarioListView.vue'),
        meta: { permissionAny: ['inventario.view', 'inventario.manage'] },
      },
      {
        path: 'entradas',
        name: 'entradas',
        component: () => import('@/views/EntradasListView.vue'),
        meta: { permissionAny: ['entradas.view', 'entradas.manage'] },
      },
      {
        path: 'entradas/nueva',
        name: 'entrada-create',
        component: () => import('@/views/EntradaCreateView.vue'),
        meta: { permissionAny: ['entradas.manage'] },
      },
      {
        path: 'entradas/:id',
        name: 'entrada-detail',
        component: () => import('@/views/EntradaDetailView.vue'),
        props: true,
        meta: { permissionAny: ['entradas.view', 'entradas.manage'] },
      },
      {
        path: 'salidas',
        name: 'salidas',
        component: () => import('@/views/SalidasListView.vue'),
        meta: { permissionAny: ['salidas.view', 'salidas.manage'] },
      },
      {
        path: 'salidas/nueva',
        name: 'salida-create',
        component: () => import('@/views/SalidaCreateView.vue'),
        meta: { permissionAny: ['salidas.manage'] },
      },
      {
        path: 'salidas/:id',
        name: 'salida-detail',
        component: () => import('@/views/SalidaDetailView.vue'),
        props: true,
        meta: { permissionAny: ['salidas.view', 'salidas.manage'] },
      },
      {
        path: 'clientes',
        name: 'clientes',
        component: () => import('@/views/ClientesListView.vue'),
        meta: { permissionAny: ['clientes.view', 'clientes.manage', 'clientes.*'] },
      },
      {
        path: 'proveedores',
        name: 'proveedores',
        component: () => import('@/views/ProveedoresListView.vue'),
        meta: { permissionAny: ['proveedores.view', 'proveedores.manage', 'proveedores.*'] },
      },
      {
        path: 'proveedores/:id',
        name: 'proveedor-detail',
        component: () => import('@/views/ProveedorDetailView.vue'),
        props: true,
        meta: { permissionAny: ['proveedores.view', 'proveedores.manage', 'proveedores.*'] },
      },
      {
        path: 'productos',
        name: 'productos',
        component: () => import('@/views/ProductosListView.vue'),
        meta: { permissionAny: ['productos.view', 'productos.manage', 'productos.*'] },
      },
    ],
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()
  if (!auth.ready) {
    await auth.hydrate()
  }
  if (to.meta.auth && !auth.isAuthenticated) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }
  if (to.meta.guest && auth.isAuthenticated) {
    return { name: 'home' }
  }
  if (to.meta.permissionAny && !auth.canAny(...to.meta.permissionAny)) {
    return { name: 'home' }
  }
  return true
})

export default router
