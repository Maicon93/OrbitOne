import { axiosInstance } from '@/plugins/axios'

function extractMessage(error) {
  if (error.response?.data?.mensagem) {
    return error.response.data.mensagem
  }

  if (error.response?.data?.message) {
    return error.response.data.message
  }

  if (error.message) {
    return error.message
  }

  return 'Não foi possível completar a operação.'
}

async function handleRequest(method, url, payload, config = {}) {
  try {
    const response = await axiosInstance.request({
      method,
      url,
      data: payload,
      ...config,
    })

    return response.data
  } catch (error) {
    throw new Error(extractMessage(error))
  }
}

export function httpGet(url, config) {
  return handleRequest('get', url, null, config)
}

export function httpPost(url, payload, config) {
  return handleRequest('post', url, payload, config)
}

export function httpPut(url, payload, config) {
  return handleRequest('put', url, payload, config)
}

export function httpDelete(url, config) {
  return handleRequest('delete', url, null, config)
}
