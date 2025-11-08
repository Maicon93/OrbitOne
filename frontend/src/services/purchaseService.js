import { httpDelete, httpGet, httpPost, httpPut } from '@/services/httpClient'

function buildFilters(filters = {}) {
  return {
    supplier: filters.supplier ?? undefined,
    date_start: filters.dateStart ?? filters.date_start ?? undefined,
    date_end: filters.dateEnd ?? filters.date_end ?? undefined,
  }
}

function mapPurchaseItem(item = {}) {
  return {
    id: item.id,
    productId: item.product_id,
    product: item.product,
    quantity: Number(item.quantity),
    unitCost: Number(item.unit_cost),
    subtotal: Number(item.subtotal),
  }
}

function mapPurchaseResponse(purchase = {}) {
  return {
    id: purchase.id,
    supplier: purchase.supplier,
    supplierId: Number(purchase.supplier_id),
    totalAmount: Number(purchase.total_amount),
    createdAt: purchase.created_at,
    items: Array.isArray(purchase.items) ? purchase.items.map(mapPurchaseItem) : [],
  }
}

function serializePurchasePayload(payload = {}) {
  const supplierId = Number(payload.supplierId ?? payload.supplier_id)

  return {
    supplier_id: Number.isFinite(supplierId) ? supplierId : null,
    items: Array.isArray(payload.items)
      ? payload.items.map((item) => {
          const productId = Number(item.productId ?? item.product_id)

          return {
            product_id: Number.isFinite(productId) ? productId : null,
            quantity: Number(item.quantity) || 0,
            unit_cost: Number(item.unitCost ?? item.unit_cost) || 0,
          }
        })
      : [],
  }
}

export async function fetchPurchases(filters = {}) {
  const params = buildFilters(filters)
  const response = await httpGet('/api/purchases', { params })
  return Array.isArray(response?.data?.purchases) ? response.data.purchases.map(mapPurchaseResponse) : []
}

export async function createPurchase(payload) {
  const response = await httpPost('/api/purchases', serializePurchasePayload(payload))
  return response?.data?.purchase ? mapPurchaseResponse(response.data.purchase) : null
}

export async function updatePurchase(purchaseId, payload) {
  const response = await httpPut(`/api/purchases/${purchaseId}`, serializePurchasePayload(payload))
  return response?.data?.purchase ? mapPurchaseResponse(response.data.purchase) : null
}

export async function deletePurchase(purchaseId) {
  return httpDelete(`/api/purchases/${purchaseId}`)
}
