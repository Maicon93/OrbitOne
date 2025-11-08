import { httpGet, httpPost, httpPut, httpDelete } from '@/services/httpClient'

function mapProductResponse(product = {}) {
  return {
    id: product.id,
    name: product.name,
    averageCost: product.average_cost,
    salePrice: product.sale_price,
    stockQuantity: product.stock_quantity,
  }
}

function serializeProductPayload(payload = {}) {
  const serialized = {}

  if (payload.name !== undefined) {
    serialized.name = payload.name
  }

  if (payload.salePrice !== undefined) {
    serialized.sale_price = payload.salePrice
  }

  return serialized
}

export async function fetchProducts() {
  const response = await httpGet('/api/products')
  return Array.isArray(response?.data?.products) ? response.data.products.map(mapProductResponse) : []
}

export async function createProduct(payload) {
  const response = await httpPost('/api/products', serializeProductPayload(payload))
  return response?.data?.product ? mapProductResponse(response.data.product) : null
}

export async function updateProduct(id, payload) {
  const response = await httpPut(`/api/products/${id}`, serializeProductPayload(payload))
  return response?.data?.product ? mapProductResponse(response.data.product) : null
}

export async function deleteProduct(id) {
  return httpDelete(`/api/products/${id}`)
}

export async function fetchProductReport(filters = {}) {
  const params = new URLSearchParams()

  if (filters.product) {
    params.append('product', filters.product)
  }

  if (filters.dateStart) {
    params.append('date_start', filters.dateStart)
  }

  if (filters.dateEnd) {
    params.append('date_end', filters.dateEnd)
  }

  const queryString = params.toString()
  const url = queryString ? `/api/products/report?${queryString}` : '/api/products/report'

  const response = await httpGet(url)
  return Array.isArray(response?.data?.products) ? response.data.products : []
}
