<template>
  <v-container fluid class="purchase-dashboard">
    <v-card class="purchase-table" elevation="2">
      <v-card-title class="d-flex align-center justify-space-between">
        <div>
          <div class="text-subtitle-1 font-weight-bold">Histórico de compras</div>
          <div class="text-caption text-medium-emphasis">
            Consulte os lançamentos mais recentes
          </div>
        </div>
        <div class="d-flex align-center" style="gap: 8px">
          <v-btn color="primary" prepend-icon="mdi-plus" @click="openCreateModal">
            registrar compra
          </v-btn>
          <v-btn icon="mdi-refresh" variant="text" @click="loadPurchases" :loading="loading" />
        </div>
      </v-card-title>

      <v-data-table
        :headers="tableHeaders"
        :items="purchases"
        :loading="loading"
        :items-per-page="5"
        no-data-text="Nenhuma compra encontrada."
        class="purchase-table__grid"
      >
        <template #item.totalAmount="{ item }">
          {{ formatCurrency(item.totalAmount) }}
        </template>

        <template #item.items="{ item }">
          <v-list density="compact">
            <v-list-item
              v-for="product in item.items"
              :key="product.id"
            >
              <template #prepend>
                <v-avatar color="primary" size="28">
                  <span class="text-caption font-weight-bold">
                    {{ product.quantity }}
                  </span>
                </v-avatar>
              </template>
              <v-list-item-title class="text-body-2 font-weight-medium" style="white-space: normal; overflow: visible;">
                {{ product.product || 'Produto removido' }}
              </v-list-item-title>
              <v-list-item-subtitle class="text-caption">
                {{ formatCurrency(product.unitCost) }} •
                {{ formatCurrency(product.subtotal) }}
              </v-list-item-subtitle>
            </v-list-item>
          </v-list>
        </template>
        <template #item.actions="{ item }">
          <div class="purchase-table__actions">
            <v-btn icon="mdi-pencil" variant="text" color="primary" @click="openEditModal(item)" />
            <v-btn
              icon="mdi-delete"
              variant="text"
              color="error"
              :loading="deletingId === item.id"
              @click="handleDelete(item)"
            />
          </div>
        </template>
      </v-data-table>
    </v-card>

    <purchase-modal
      ref="purchaseModal"
      :model-value="dialogVisible"
      :products="productOptions"
      :suppliers="supplierOptions"
      :submitting="saving"
      :purchase="editingPurchase"
      @update:model-value="handleDialogToggle"
      @save="handleSave"
    />
  </v-container>
</template>

<script>
import PurchaseModal from '@/components/purchases/PurchaseModal.vue'
import { fetchProducts } from '@/services/productService'
import { fetchSuppliers } from '@/services/supplierService'
import { fetchPurchases, createPurchase, deletePurchase, updatePurchase } from '@/services/purchaseService'

export default {
  name: 'PurchaseDashboard',

  components: {
    PurchaseModal,
  },

  inject: ['$confirm'],

  data() {
    return {
      productOptions: [],
      supplierOptions: [],
      purchases: [],
      loading: false,
      saving: false,
      dialogVisible: false,
      editingPurchase: null,
      deletingId: null,
    }
  },

  computed: {
    tableHeaders() {
      return [
        { title: 'ID', key: 'id', sortable: false, width: 60 },
        { title: 'Fornecedor', key: 'supplier', sortable: false },
        { title: 'Total', key: 'totalAmount', sortable: false, width: 120 },
        { title: 'Itens', key: 'items', sortable: false },
        { title: 'Ações', key: 'actions', sortable: false, width: 100 },
      ]
    },
  },

  methods: {
    formatCurrency(value) {
      return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
      }).format(Number(value) || 0)
    },

    async loadProducts() {
      this.productOptions = await fetchProducts()
    },

    async loadSuppliers() {
      this.supplierOptions = await fetchSuppliers()
    },

    async loadPurchases() {
      this.loading = true
      try {
        this.purchases = await fetchPurchases()
      } finally {
        this.loading = false
      }
    },

    openCreateModal() {
      this.editingPurchase = null
      this.dialogVisible = true
    },

    openEditModal(purchase) {
      this.editingPurchase = JSON.parse(JSON.stringify(purchase))
      this.dialogVisible = true
    },

    handleDialogToggle(value) {
      this.dialogVisible = value
      if (!value) {
        this.editingPurchase = null
        this.$refs.purchaseModal?.resetForm()
      }
    },

    async handleSave(payload) {
      this.saving = true
      try {
        if (this.editingPurchase) {
          await updatePurchase(this.editingPurchase.id, payload)
        } else {
          await createPurchase(payload)
        }
        this.handleDialogToggle(false)
        await this.loadPurchases()
        await this.loadProducts()
      } finally {
        this.saving = false
      }
    },

    async handleDelete(purchase) {
      const confirmFn =
        this.$confirm ?? ((message) => Promise.resolve(window.confirm(message)))
      const confirmed = await confirmFn(`Deseja remover a compra #${purchase.id}?`)
      if (!confirmed) {
        return
      }

      this.deletingId = purchase.id
      try {
        await deletePurchase(purchase.id)
        await this.loadPurchases()
        await this.loadProducts()
      } finally {
        this.deletingId = null
      }
    },
  },

  mounted() {
    this.loadProducts()
    this.loadSuppliers()
    this.loadPurchases()
  },
}
</script>

<style scoped>
.purchase-dashboard {
  padding: 0;
}

.purchase-table {
  border-radius: 2px;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.purchase-table__grid {
  flex: 1;
}

.purchase-table__actions {
  display: flex;
  gap: 4px;
}
</style>
