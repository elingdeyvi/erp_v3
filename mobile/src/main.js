import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import { useAuthStore } from './stores/auth'
import { useOfflineStore } from './stores/offline'
import './assets/main.css'

const app = createApp(App)
const pinia = createPinia()

app.use(pinia)
app.use(router)

const offline = useOfflineStore(pinia)
const auth = useAuthStore(pinia)

offline
  .init()
  .catch(() => {})
  .finally(() => {
    auth.hydrate().finally(() => {
      app.mount('#app')
    })
  })
