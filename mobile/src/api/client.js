import axios from 'axios'
import { Capacitor, CapacitorHttp } from '@capacitor/core'
import { Preferences } from '@capacitor/preferences'

const TOKEN_KEY = 'ObraLink_api_token'

export async function getStoredToken() {
  const { value } = await Preferences.get({ key: TOKEN_KEY })
  return value || null
}

export async function setStoredToken(token) {
  if (!token) {
    await Preferences.remove({ key: TOKEN_KEY })
    return
  }
  await Preferences.set({ key: TOKEN_KEY, value: token })
}

const baseURL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8001/api'

function parseJsonBody(raw) {
  if (raw == null) return raw
  if (typeof raw === 'object') return raw
  if (typeof raw !== 'string') return raw
  const text = raw.trim()
  if (!text) return raw
  if (text.startsWith('{') || text.startsWith('[')) {
    try {
      return JSON.parse(text)
    } catch {
      return raw
    }
  }
  return raw
}

export function extractAccessToken(payload) {
  if (!payload) return null
  if (typeof payload === 'string' && payload.includes('|')) return payload
  if (typeof payload.data === 'string' && payload.data.length > 8) return payload.data
  if (typeof payload.data?.data === 'string') return payload.data.data
  if (typeof payload.token === 'string') return payload.token
  return null
}

export const api = axios.create({
  baseURL,
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
  timeout: 30000,
  transformRequest: [
    (data, headers) => {
      if (data == null || (typeof FormData !== 'undefined' && data instanceof FormData)) {
        return data
      }
      if (typeof data === 'object') {
        headers['Content-Type'] = 'application/json'
        return JSON.stringify(data)
      }
      return data
    },
  ],
  transformResponse: [(data) => parseJsonBody(data)],
})

api.interceptors.request.use(async (config) => {
  const token = await getStoredToken()
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

api.interceptors.response.use(
  (response) => {
    response.data = parseJsonBody(response.data)
    return response
  },
  (error) => {
    if (error.response) {
      error.response.data = parseJsonBody(error.response.data)
    }
    return Promise.reject(error)
  },
)

export function apiErrorMessage(error, fallback = 'Error de red o del servidor.') {
  const status = error?.response?.status
  const data = parseJsonBody(error?.response?.data)

  if (status === 429) return 'Demasiados intentos. Espera un minuto e inténtalo de nuevo.'
  if (data?.errors?.password?.[0]) return data.errors.password[0]
  if (data?.errors?.email?.[0]) return data.errors.email[0]
  if (data?.message) return String(data.message)
  if (data?.errors) {
    const first = Object.values(data.errors)[0]
    if (Array.isArray(first) && first[0]) return first[0]
  }
  if (error?.message === 'Network Error' || error?.code === 'ERR_NETWORK' || error?.code === 'ECONNABORTED') {
    return 'No se pudo conectar con el servidor. Revisa internet o el API.'
  }
  if (status) return `${fallback} (HTTP ${status})`
  return fallback
}

export async function loginWithPassword(email, password) {
  const payload = { email, password, device: 'mobile' }

  if (Capacitor.isNativePlatform()) {
    const res = await CapacitorHttp.post({
      url: `${baseURL}/tokens/create`,
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
      },
      data: payload,
      connectTimeout: 30000,
      readTimeout: 30000,
    })
    const data = parseJsonBody(res.data)
    if (res.status >= 400) {
      const err = new Error(data?.message || `HTTP ${res.status}`)
      err.response = { status: res.status, data }
      throw err
    }
    return { data }
  }

  return api.post('/tokens/create', payload)
}

export { baseURL, TOKEN_KEY }
