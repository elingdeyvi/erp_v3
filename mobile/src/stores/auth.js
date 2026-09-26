import { defineStore } from 'pinia'
import { authApi, erpApi } from '@/api/erp'
import { apiErrorMessage, getStoredToken, setStoredToken, extractAccessToken } from '@/api/client'
import { useOfflineStore } from '@/stores/offline'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: null,
    user: null,
    permissions: [],
    dashboard: null,
    ready: false,
    loading: false,
    error: null,
  }),

  getters: {
    isAuthenticated: (s) => Boolean(s.token),
    can: (s) => (perm) => {
      if (!perm) return true
      if (s.permissions.includes(perm)) return true
      const [mod] = String(perm).split('.')
      return s.permissions.includes(`${mod}.*`)
    },
    canAny: (s) => (...perms) => perms.some((p) => {
      if (s.permissions.includes(p)) return true
      const [mod] = String(p).split('.')
      return s.permissions.includes(`${mod}.*`)
    }),
  },

  actions: {
    applyBootstrap(payload) {
      this.user = payload.user || null
      this.permissions = payload.permissions || []
      this.dashboard = payload.dashboard || null
    },

    async hydrate() {
      try {
        this.token = await getStoredToken()
        if (this.token) {
          await this.loadBootstrap()
        }
      } catch {
        /* keep token; user can retry */
      } finally {
        this.ready = true
      }
    },

    async login(email, password) {
      this.loading = true
      this.error = null
      const offline = useOfflineStore()
      if (!offline.online) {
        this.error = 'Necesitas internet para iniciar sesión.'
        this.loading = false
        throw new Error(this.error)
      }
      try {
        const { data } = await authApi.login(email, password)
        const token = extractAccessToken(data)
        if (!token) {
          const err = new Error('Respuesta de login inválida')
          err.response = { status: 200, data }
          throw err
        }
        await setStoredToken(token)
        this.token = token
        await this.loadBootstrap()
      } catch (e) {
        await setStoredToken(null)
        this.token = null
        this.user = null
        this.permissions = []
        this.dashboard = null
        this.error = apiErrorMessage(e, 'No se pudo iniciar sesión.')
        throw e
      } finally {
        this.loading = false
      }
    },

    async loadBootstrap() {
      const { data } = await erpApi.bootstrap()
      this.applyBootstrap(data?.data || {})
    },

    async logout() {
      try {
        await authApi.logout()
      } catch {
        /* ignore */
      }
      await this.clearSession()
    },

    async clearSession() {
      await setStoredToken(null)
      this.token = null
      this.user = null
      this.permissions = []
      this.dashboard = null
    },
  },
})
