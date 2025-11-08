import { httpDelete, httpGet, httpPost, httpPut } from '@/services/httpClient'

function buildFilters(filters = {}) {
  return {
    customer: filters.customer ?? undefined,
    date_start: filters.dateStart ?? filters.date_start ?? undefined,
    date_end: filters.dateEnd ?? filters.date_end ?? undefined,
  }
}

function mapSaleItem(item = {}) {
  return {
    id: item.id,
    productId: item.product_id,
    product: item.product,
    quantity: Number(item.quantity),
    unitPrice: Number(item.unit_price),
    profit: Number(item.profit),
    subtotal: Number(item.subtotal),
  }
}

function mapSaleResponse(sale = {}) {
  return {
    id: sale.id,
    customer: sale.customer,
    customerId: sale.customer_id,
    totalAmount: Number(sale.total_amount),
    totalCost: Number(sale.total_cost),
    totalProfit: Number(sale.total_profit),
    createdAt: sale.created_at,
    items: Array.isArray(sale.items) ? sale.items.map(mapSaleItem) : [],
  }
}

function serializeSalePayload(payload = {}) {
  const customerId = Number(payload.customerId ?? payload.customer_id)

  return {
    customer_id: Number.isFinite(customerId) ? customerId : null,
    items: Array.isArray(payload.items)
      ? payload.items.map((item) => {
          const productId = Number(item.productId ?? item.product_id)

          return {
            product_id: Number.isFinite(productId) ? productId : null,
            quantity: Number(item.quantity) || 0,
            unit_price: Number(item.unitPrice ?? item.unit_price) || 0,
          }
        })
      : [],
  }
}

export async function fetchSales(filters = {}) {
  const params = buildFilters(filters)
  const response = await httpGet('/api/sales', { params })
  return Array.isArray(response?.data?.sales) ? response.data.sales.map(mapSaleResponse) : []
}

export async function createSale(payload) {
  const response = await httpPost('/api/sales', serializeSalePayload(payload))
  return response?.data?.sale ? mapSaleResponse(response.data.sale) : null
}

export async function updateSale(saleId, payload) {
  const response = await httpPut(`/api/sales/${saleId}`, serializeSalePayload(payload))
  return response?.data?.sale ? mapSaleResponse(response.data.sale) : null
}

export async function deleteSale(saleId) {
  return httpDelete(`/api/sales/${saleId}`)
}
