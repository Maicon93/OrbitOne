<template>
  <AppDialog
    :model-value="modelValue"
    :title="modalTitle"
    @update:model-value="$emit('update:modelValue', $event)"
  >
    <v-card-text>
      <v-form ref="formRef" @submit.prevent="submitForm">
        <v-text-field
          v-model="form.name"
          label="Nome do produto"
          placeholder="Ex.: Fone Bluetooth"
          variant="outlined"
          density="compact"
          :rules="[rules.required, rules.minName]"
          spellcheck="false"
        />

        <v-text-field
          v-model="form.salePrice"
          label="Preço sugerido"
          type="number"
          prefix="R$"
          step="0.01"
          variant="outlined"
          density="compact"
          :rules="[rules.required, rules.price]"
        />
        <div v-if="suggestedPrice" class="product-modal__suggestion">
          <span>
            Sugestão (custo médio + 30%): <strong>{{ suggestedPriceFormatted }}</strong>
          </span>
          <v-btn
            size="small"
            variant="tonal"
            color="primary"
            class="ml-2"
            @click="applySuggestedPrice"
          >
            usar
          </v-btn>
        </div>
      </v-form>
    </v-card-text>

    <v-card-actions class="justify-end">
      <v-btn variant="text" @click="closeModal" :disabled="submitting">
        Cancelar
      </v-btn>
      <v-btn color="primary" :loading="submitting" @click="submitForm">
        {{ actionLabel }}
      </v-btn>
    </v-card-actions>
  </AppDialog>
</template>

<script>
import AppDialog from '@/components/common/AppDialog.vue'

export default {
  name: 'ProductModal',
  components: {
    AppDialog
  },
  props: {
    modelValue: {
      type: Boolean,
      default: false,
    },
    product: {
      type: Object,
      default: null,
    },
    submitting: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      form: {
        name: '',
        salePrice: '',
      },
      rules: {
        required: (value) => !!value || 'Campo obrigatório.',
        minName: (value) =>
          !value || value.trim().length >= 3 || 'Informe pelo menos 3 caracteres.',
        price: (value) => Number(value) > 0 || 'O preço deve ser maior que zero.',
      },
    }
  },
  computed: {
    isEditing() {
      return Boolean(this.product)
    },
    modalTitle() {
      return this.isEditing ? 'Editar produto' : 'Novo produto'
    },
    actionLabel() {
      return this.isEditing ? 'Salvar alterações' : 'Salvar produto'
    },
    suggestedPrice() {
      const cost = Number(this.product?.averageCost)
      if (!cost) {
        return null
      }
      return Number((cost * 1.3).toFixed(2))
    },
    suggestedPriceFormatted() {
      if (!this.suggestedPrice) {
        return ''
      }

      return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
      }).format(this.suggestedPrice)
    },
  },
  watch: {
    product: {
      immediate: true,
      handler(value) {
        if (value) {
          this.form = {
            name: value.name ?? '',
            salePrice: value.salePrice ?? '',
          }
        } else {
          this.resetForm()
        }
      },
    },
    modelValue(value) {
      if (!value) {
        this.resetForm()
      }
    },
  },
  methods: {
    async submitForm() {
      const { valid } = await this.$refs.formRef.validate()
      if (!valid) {
        return
      }

      this.$emit('save', {
        name: this.form.name.trim(),
        salePrice: Number(this.form.salePrice),
      })
    },
    resetForm() {
      this.form = {
        name: '',
        salePrice: '',
      }
      this.$refs.formRef?.resetValidation()
    },
    closeModal() {
      this.$emit('update:modelValue', false)
    },
    applySuggestedPrice() {
      if (this.suggestedPrice) {
        this.form.salePrice = this.suggestedPrice
      }
    },
  },
}
</script>

<style scoped>
.product-modal {
  border-radius: 2px;
}

.product-modal__suggestion {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: -4px;
  margin-bottom: 8px;
  font-size: 0.85rem;
  color: var(--v-theme-on-surface-variant);
}
</style>
