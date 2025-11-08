<template>
  <v-container fluid class="supplier-dashboard">
    <v-card class="supplier-table" elevation="2">
      <v-card-title class="d-flex align-center justify-space-between">
        <div>
          <div class="text-subtitle-1 font-weight-bold">Fornecedores cadastrados</div>
          <div class="text-caption text-medium-emphasis">
            Organize os parceiros utilizados nas compras
          </div>
        </div>
        <div class="d-flex align-center" style="gap: 8px">
          <v-btn color="primary" prepend-icon="mdi-plus" @click="openCreateModal">
            novo fornecedor
          </v-btn>
          <v-btn icon="mdi-refresh" variant="text" @click="loadSuppliers" :loading="loading" />
        </div>
      </v-card-title>

      <v-data-table
        :headers="tableHeaders"
        :items="suppliers"
        :loading="loading"
        class="supplier-table__grid"
        no-data-text="Nenhum fornecedor encontrado."
      >
        <template #item.document="{ item }">
          <span v-if="item.document">{{ item.document }}</span>
          <span v-else class="text-disabled">—</span>
        </template>
        <template #item.actions="{ item }">
          <div class="supplier-table__actions">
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

    <supplier-modal
      ref="supplierModal"
      :model-value="dialogVisible"
      :supplier="editingSupplier"
      :submitting="saving"
      @update:model-value="handleDialogToggle"
      @save="handleSave"
    />
  </v-container>
</template>

<script>
import SupplierModal from '@/components/suppliers/SupplierModal.vue'
import {
  fetchSuppliers,
  createSupplier,
  updateSupplier,
  deleteSupplier,
} from '@/services/supplierService'

export default {
  name: 'SupplierDashboard',

  components: {
    SupplierModal,
  },

  inject: ['$confirm'],

  data() {
    return {
      suppliers: [],
      loading: false,
      saving: false,
      deletingId: null,
      dialogVisible: false,
      editingSupplier: null,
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
    async loadSuppliers() {
      this.loading = true
      try {
        this.suppliers = await fetchSuppliers()
      } finally {
        this.loading = false
      }
    },

    openCreateModal() {
      this.editingSupplier = null
      this.dialogVisible = true
    },

    openEditModal(supplier) {
      this.editingSupplier = JSON.parse(JSON.stringify(supplier))
      this.dialogVisible = true
    },

    handleDialogToggle(value) {
      this.dialogVisible = value
      if (!value) {
        this.editingSupplier = null
        this.$refs.supplierModal?.resetForm()
      }
    },

    async handleSave(payload) {
      this.saving = true
      try {
        if (this.editingSupplier) {
          await updateSupplier(this.editingSupplier.id, payload)
        } else {
          await createSupplier(payload)
        }
        this.handleDialogToggle(false)
        await this.loadSuppliers()
      } finally {
        this.saving = false
      }
    },

    async handleDelete(supplier) {
      const confirmFn =
        this.$confirm ?? ((message) => Promise.resolve(window.confirm(message)))
      const confirmed = await confirmFn(`Deseja remover o fornecedor "${supplier.name}"?`)
      if (!confirmed) {
        return
      }

      this.deletingId = supplier.id
      try {
        await deleteSupplier(supplier.id)
        await this.loadSuppliers()
      } finally {
        this.deletingId = null
      }
    },
  },

  mounted() {
    this.loadSuppliers()
  },
}
</script>

<style scoped>
.supplier-dashboard {
  padding: 0;
}

.supplier-table {
  border-radius: 2px;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.supplier-table__grid {
  flex: 1;
}

.supplier-table__actions {
  display: flex;
  gap: 4px;
}
</style>
