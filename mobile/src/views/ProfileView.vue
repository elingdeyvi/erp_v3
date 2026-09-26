<template>
  <div class="page">
    <h1 class="page-title">Mi perfil</h1>
    <p class="page-sub">Datos de tu cuenta</p>

    <LoadingState v-if="loading" />
    <div v-else-if="error" class="msg-error">{{ error }}</div>
    <template v-else>
      <div v-if="okMsg" class="msg-ok">{{ okMsg }}</div>

      <form class="detail-card" @submit.prevent="saveProfile">
        <div class="field">
          <label for="name">Nombre</label>
          <input id="name" v-model="form.name" type="text" required />
        </div>
        <div class="field">
          <label for="email">Correo</label>
          <input id="email" v-model="form.email" type="email" required />
        </div>
        <div v-if="roles.length" class="field">
          <label>Roles</label>
          <div class="roles">
            <span v-for="r in roles" :key="r" class="badge">{{ r }}</span>
          </div>
        </div>
        <button class="btn btn-primary" type="submit" :disabled="saving">
          {{ saving ? 'Guardando…' : 'Guardar perfil' }}
        </button>
      </form>

      <h2 class="section">Cambiar contraseña</h2>
      <form class="detail-card" @submit.prevent="savePassword">
        <div class="field">
          <label for="current_password">Contraseña actual</label>
          <input id="current_password" v-model="pwd.current_password" type="password" required autocomplete="current-password" />
        </div>
        <div class="field">
          <label for="password">Nueva contraseña</label>
          <input id="password" v-model="pwd.password" type="password" required autocomplete="new-password" />
        </div>
        <div class="field">
          <label for="password_confirmation">Confirmar</label>
          <input id="password_confirmation" v-model="pwd.password_confirmation" type="password" required autocomplete="new-password" />
        </div>
        <button class="btn btn-primary" type="submit" :disabled="savingPwd">
          {{ savingPwd ? 'Actualizando…' : 'Actualizar contraseña' }}
        </button>
      </form>
    </template>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue'
import { authApi } from '@/api/erp'
import { apiErrorMessage } from '@/api/client'
import { useAuthStore } from '@/stores/auth'
import LoadingState from '@/components/LoadingState.vue'

const auth = useAuthStore()
const loading = ref(true)
const saving = ref(false)
const savingPwd = ref(false)
const error = ref('')
const okMsg = ref('')
const roles = ref([])

const form = reactive({
  name: '',
  email: '',
})

const pwd = reactive({
  current_password: '',
  password: '',
  password_confirmation: '',
})

async function load() {
  loading.value = true
  error.value = ''
  try {
    const { data } = await authApi.profile()
    const u = data?.data || {}
    form.name = u.name || ''
    form.email = u.email || ''
    roles.value = u.roles || []
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function saveProfile() {
  saving.value = true
  okMsg.value = ''
  error.value = ''
  try {
    const { data } = await authApi.updateProfile({
      name: form.name.trim(),
      email: form.email.trim(),
    })
    okMsg.value = data?.message || 'Perfil actualizado.'
    if (auth.user) {
      auth.user = { ...auth.user, name: form.name, email: form.email }
    }
    roles.value = data?.data?.roles || roles.value
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    saving.value = false
  }
}

async function savePassword() {
  savingPwd.value = true
  okMsg.value = ''
  error.value = ''
  try {
    const { data } = await authApi.updatePassword({ ...pwd })
    okMsg.value = data?.message || 'Contraseña actualizada.'
    pwd.current_password = ''
    pwd.password = ''
    pwd.password_confirmation = ''
  } catch (e) {
    error.value = apiErrorMessage(e)
  } finally {
    savingPwd.value = false
  }
}

onMounted(load)
</script>

<style scoped>
.section {
  font-size: 1.05rem;
  margin: 20px 0 10px;
  font-weight: 700;
}
.roles {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}
</style>
