import { httpDelete, httpGet, httpPost, httpPut } from '@/services/httpClient'

function mapCustomerResponse(customer = {}) {
  return {
    id: customer.id,
    name: customer.name,
    document: customer.document,
  }
}

function serializeCustomerPayload(payload = {}) {
  const serialized = {}

  if (payload.name !== undefined) {
    serialized.name = payload.name
  }

  if (payload.document !== undefined) {
    serialized.document = payload.document
  }

  return serialized
}

export async function fetchCustomers() {
  const response = await httpGet('/api/customers')
  return Array.isArray(response?.data?.customers) ? response.data.customers.map(mapCustomerResponse) : []
}

export async function createCustomer(payload) {
  const response = await httpPost('/api/customers', serializeCustomerPayload(payload))
  return response?.data?.customer ? mapCustomerResponse(response.data.customer) : null
}

export async function updateCustomer(customerId, payload) {
  const response = await httpPut(`/api/customers/${customerId}`, serializeCustomerPayload(payload))
  return response?.data?.customer ? mapCustomerResponse(response.data.customer) : null
}

export async function deleteCustomer(customerId) {
  return httpDelete(`/api/customers/${customerId}`)
}
