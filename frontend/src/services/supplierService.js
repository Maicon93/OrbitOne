import { httpDelete, httpGet, httpPost, httpPut } from '@/services/httpClient'

function mapSupplierResponse(supplier = {}) {
  return {
    id: supplier.id,
    name: supplier.name,
    document: supplier.document,
  }
}

function serializeSupplierPayload(payload = {}) {
  const serialized = {}

  if (payload.name !== undefined) {
    serialized.name = payload.name
  }

  if (payload.document !== undefined) {
    serialized.document = payload.document
  }

  return serialized
}

export async function fetchSuppliers() {
  const response = await httpGet('/api/suppliers')
  return Array.isArray(response?.data?.suppliers) ? response.data.suppliers.map(mapSupplierResponse) : []
}

export async function createSupplier(payload) {
  const response = await httpPost('/api/suppliers', serializeSupplierPayload(payload))
  return response?.data?.supplier ? mapSupplierResponse(response.data.supplier) : null
}

export async function updateSupplier(supplierId, payload) {
  const response = await httpPut(`/api/suppliers/${supplierId}`, serializeSupplierPayload(payload))
  return response?.data?.supplier ? mapSupplierResponse(response.data.supplier) : null
}

export async function deleteSupplier(supplierId) {
  return httpDelete(`/api/suppliers/${supplierId}`)
}
