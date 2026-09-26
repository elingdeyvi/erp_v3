import { defineStore } from 'pinia'
import { Network } from '@capacitor/network'
import { Capacitor } from '@capacitor/core'

export const useOfflineStore = defineStore('offline', {
  state: () => ({
    online: true,
    ready: false,
  }),

  actions: {
    async init() {
      try {
        if (Capacitor.isNativePlatform()) {
          const status = await Network.getStatus()
          this.online = status.connected
          Network.addListener('networkStatusChange', (s) => {
            this.online = s.connected
          })
        } else {
          this.online = typeof navigator !== 'undefined' ? navigator.onLine : true
          window.addEventListener('online', () => {
            this.online = true
          })
          window.addEventListener('offline', () => {
            this.online = false
          })
        }
      } catch {
        this.online = true
      } finally {
        this.ready = true
      }
    },

    friendlyNetworkMessage(e) {
      if (!this.online) return 'Sin conexión. Revisa tu red.'
      return e?.message || 'No se pudo cargar.'
    },
  },
})
