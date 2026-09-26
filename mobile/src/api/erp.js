import { api, loginWithPassword } from './client'

export const authApi = {
  login: (email, password) => loginWithPassword(email, password),
  logout: () => api.post('/tokens/logout'),
  profile: () => api.get('/mobile/profile'),
  updateProfile: (payload) => api.put('/mobile/profile', payload),
  updatePassword: (payload) => api.put('/mobile/profile/password', payload),
}

export const erpApi = {
  bootstrap: () => api.get('/mobile/bootstrap'),
  ventas: (params = {}) => api.get('/mobile/ventas', { params }),
  venta: (id) => api.get(`/mobile/ventas/${id}`),
  ventaAction: (id, action) => api.post(`/mobile/ventas/${id}/${action}`),
  requisiciones: (params = {}) => api.get('/mobile/requisiciones', { params }),
  requisicion: (id) => api.get(`/mobile/requisiciones/${id}`),
  requisicionAction: (id, action) => api.post(`/mobile/requisiciones/${id}/${action}`),
  ordenes: (params = {}) => api.get('/mobile/ordenes-compras', { params }),
  orden: (id) => api.get(`/mobile/ordenes-compras/${id}`),
  ordenAction: (id, action) => api.post(`/mobile/ordenes-compras/${id}/${action}`),
  inventario: (params = {}) => api.get('/mobile/inventario', { params }),
  clientes: (params = {}) => api.get('/mobile/clientes', { params }),
  productos: (params = {}) => api.get('/mobile/productos', { params }),
  proveedores: (params = {}) => api.get('/mobile/proveedores', { params }),
  proveedor: (id) => api.get(`/mobile/proveedores/${id}`),
  entradas: (params = {}) => api.get('/mobile/entradas', { params }),
  entrada: (id) => api.get(`/mobile/entradas/${id}`),
  entradaMeta: () => api.get('/mobile/entradas/meta'),
  storeEntrada: (payload) => api.post('/mobile/entradas', payload),
  destroyEntrada: (id) => api.delete(`/mobile/entradas/${id}`),
  salidas: (params = {}) => api.get('/mobile/salidas', { params }),
  salida: (id) => api.get(`/mobile/salidas/${id}`),
  salidaMeta: () => api.get('/mobile/salidas/meta'),
  storeSalida: (payload) => api.post('/mobile/salidas', payload),
  destroySalida: (id) => api.delete(`/mobile/salidas/${id}`),
}
