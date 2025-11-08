import axios from 'axios'
import { useToast } from 'vue-toastification'

const axiosInstance = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '',
})

/**
 * Extract user-friendly error message from API response
 */
function getErrorMessage(error) {
  // API returned error message
  if (error.response?.data?.message) {
    return error.response.data.message
  }

  // Network or timeout errors
  if (error.code === 'ECONNABORTED') {
    return 'A requisição demorou muito tempo. Tente novamente.'
  }

  if (error.code === 'ERR_NETWORK' || !error.response) {
    return 'Não foi possível conectar ao servidor. Verifique sua conexão.'
  }

  // HTTP status-based messages
  const status = error.response?.status

  if (status === 400) {
    return 'Dados inválidos. Verifique as informações e tente novamente.'
  }

  if (status === 401) {
    return 'Sessão expirada. Por favor, faça login novamente.'
  }

  if (status === 403) {
    return 'Você não tem permissão para realizar esta ação.'
  }

  if (status === 404) {
    return 'Recurso não encontrado.'
  }

  if (status === 409) {
    return 'Conflito detectado. O recurso pode já existir ou estar em uso.'
  }

  if (status === 422) {
    return 'Os dados enviados estão incorretos. Verifique e tente novamente.'
  }

  if (status >= 500) {
    return 'Erro no servidor. Tente novamente mais tarde.'
  }

  // Fallback message
  return 'Ocorreu um erro inesperado. Tente novamente.'
}

// Response interceptor to show toast messages
axiosInstance.interceptors.response.use(
  (response) => {
    // If API returns a success message, show toast
    if (response.data?.message) {
      const toast = useToast()
      toast.success(response.data.message)
    }
    return response
  },
  (error) => {
    // Show user-friendly error toast
    const toast = useToast()
    const message = getErrorMessage(error)
    toast.error(message)

    return Promise.reject(error)
  }
)

export const axiosPlugin = {
  install(app) {
    app.config.globalProperties.$axios = axiosInstance
    app.provide('axios', axiosInstance)
  },
}

export { axiosInstance }

export default axiosPlugin
