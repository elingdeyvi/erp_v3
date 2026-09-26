<template>
  <div class="login-page">
    <div class="brand">
      <img class="brand-logo" src="@/assets/app-icon.png" alt="ObraLink" width="88" height="88" />
      <p class="brand-name">ObraLink ERP</p>
      <h1>Móvil</h1>
      <p class="brand-sub">Ventas, requisiciones, órdenes e inventario en campo.</p>
    </div>

    <form class="login-form" @submit.prevent="onSubmit">
      <div v-if="error" class="msg-error">{{ error }}</div>

      <div class="field">
        <label for="email">Correo</label>
        <input id="email" v-model="email" type="email" autocomplete="username" required placeholder="admin@obralink.demo" />
      </div>
      <div class="field">
        <label for="password">Contraseña</label>
        <input id="password" v-model="password" type="password" autocomplete="current-password" required />
      </div>

      <button class="btn btn-primary" type="submit" :disabled="loading">
        {{ loading ? 'Entrando…' : 'Entrar' }}
      </button>
      <p class="api-hint muted">API: {{ apiBase }}</p>
    </form>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { baseURL } from '@/api/client'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

const email = ref('')
const password = ref('')
const loading = ref(false)
const error = ref('')
const apiBase = computed(() => baseURL)

async function onSubmit() {
  loading.value = true
  error.value = ''
  try {
    await auth.login(email.value.trim(), password.value)
    router.replace(route.query.redirect || { name: 'home' })
  } catch {
    error.value = auth.error || 'No se pudo iniciar sesión.'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.login-page {
  min-height: 100dvh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  padding: max(28px, env(safe-area-inset-top, 0px)) 20px max(40px, env(safe-area-inset-bottom, 0px));
  max-width: 440px;
  margin: 0 auto;
}
.brand-logo {
  display: block;
  width: 88px;
  height: 88px;
  border-radius: 20px;
  margin-bottom: 14px;
  box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
}
.brand-name {
  margin: 0;
  font-size: 0.85rem;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--accent);
  font-weight: 700;
}
.brand h1 {
  margin: 8px 0 10px;
  font-size: 2.4rem;
  letter-spacing: -0.03em;
}
.brand-sub {
  margin: 0 0 28px;
  color: var(--muted);
  line-height: 1.45;
}
.api-hint {
  margin-top: 16px;
  font-size: 0.75rem;
  word-break: break-all;
  text-align: center;
}
</style>
