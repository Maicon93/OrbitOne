<template>
  <v-container fluid class="customer-dashboard">
    <v-card class="customer-table" elevation="2">
      <v-card-title class="d-flex align-center justify-space-between">
        <div>
          <div class="text-subtitle-1 font-weight-bold">Clientes cadastrados</div>
          <div class="text-caption text-medium-emphasis">
            Gerencie compradores disponíveis para as vendas
          </div>
        </div>
        <div class="d-flex align-center" style="gap: 8px">
          <v-btn color="primary" prepend-icon="mdi-plus" @click="openCreateModal">
            novo cliente
          </v-btn>
          <v-btn icon="mdi-refresh" variant="text" @click="loadCustomers" :loading="loading" />
        </div>
      </v-card-title>

      <v-data-table
        :headers="tableHeaders"
        :items="customers"
        :loading="loading"
        class="customer-table__grid"
        no-data-text="Nenhum cliente encontrado."
      >
        <template #item.document="{ item }">
          <code>{{ item.document }}</code>
        </template>
        <template #item.actions="{ item }">
          <div class="customer-table__actions">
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

    <customer-modal
      ref="customerModal"
      :model-value="dialogVisible"
      :customer="editingCustomer"
      :submitting="saving"
      @update:model-value="handleDialogToggle"
      @save="handleSave"
    />
  </v-container>
</template>

<script>
import CustomerModal from '@/components/customers/CustomerModal.vue'
import { fetchCustomers, createCustomer, updateCustomer, deleteCustomer } from '@/services/customerService'

export default {
  name: 'CustomerDashboard',
  components: {
    CustomerModal,
  },
  inject: ['$confirm'],
  data() {
    return {
      customers: [],
      loading: false,
      saving: false,
      deletingId: null,
      dialogVisible: false,
      editingCustomer: null,
    }
  },

  computed: {
    tableHeaders() {
      return [
        { title: 'ID', key: 'id', sortable: false, width: 60 },
        { title: 'Nome', key: 'name', sortable: false },
        { title: 'Documento', key: 'document', sortable: false, width: 180 },
        { title: 'Ações', key: 'actions', sortable: false, width: 100 },
      ]
    },
  },

  methods: {
    async loadCustomers() {
      this.loading = true
      try {
        this.customers = await fetchCustomers()
      } finally {
        this.loading = false
      }
    },

    openCreateModal() {
      this.editingCustomer = null
      this.dialogVisible = true
    },

    openEditModal(customer) {
      this.editingCustomer = JSON.parse(JSON.stringify(customer))
      this.dialogVisible = true
    },

    handleDialogToggle(value) {
      this.dialogVisible = value
      if (!value) {
        this.editingCustomer = null
        this.$refs.customerModal?.resetForm()
      }
    },

    async handleSave(payload) {
      this.saving = true
      try {
        if (this.editingCustomer) {
          await updateCustomer(this.editingCustomer.id, payload)
        } else {
          await createCustomer(payload)
        }
        this.handleDialogToggle(false)
        await this.loadCustomers()
      } finally {
        this.saving = false
      }
    },

    async handleDelete(customer) {
      const confirmFn =
        this.$confirm ?? ((message) => Promise.resolve(window.confirm(message)))
      const confirmed = await confirmFn(`Deseja remover o cliente "${customer.name}"?`)
      if (!confirmed) {
        return
      }

      this.deletingId = customer.id
      try {
        await deleteCustomer(customer.id)
        await this.loadCustomers()
      } finally {
        this.deletingId = null
      }
    },
  },

  mounted() {
    this.loadCustomers()
  },
}
</script>

<style scoped>
.customer-dashboard {
  padding: 0;
}

.customer-table {
  border-radius: 2px;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.customer-table__grid {
  flex: 1;
}

.customer-table__actions {
  display: flex;
  gap: 4px;
}
</style>
