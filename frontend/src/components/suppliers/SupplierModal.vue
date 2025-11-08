<template>
  <AppDialog
    :model-value="modelValue"
    :title="modalTitle"
    max-width="520"
    @update:model-value="$emit('update:model-value', $event)"
  >
    <v-card-text>
      <v-form ref="formRef" @submit.prevent="submitForm">
        <v-text-field
          v-model="form.name"
          label="Nome do fornecedor"
          variant="outlined"
          density="compact"
          :rules="[rules.required, rules.minName]"
          spellcheck="false"
        />
        <v-text-field
          v-model="form.document"
          label="Documento (CNPJ - opcional)"
          placeholder="00.000.000/0000-00"
          variant="outlined"
          density="compact"
          spellcheck="false"
          maxlength="18"
          :rules="[rules.cnpj]"
          @input="applyCnpjMask"
        />
        <v-btn
          block
          color="primary"
          type="submit"
          :loading="submitting"
        >
          {{ submitLabel }}
        </v-btn>
      </v-form>
    </v-card-text>
  </AppDialog>
</template>

<script>
import AppDialog from '@/components/common/AppDialog.vue'

export default {
  name: 'SupplierModal',
  components: {
    AppDialog
  },
  props: {
    modelValue: {
      type: Boolean,
      default: false,
    },
    supplier: {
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
        document: '',
      },
      rules: {
        required: (value) => !!value || 'Campo obrigatório.',
        minName: (value) =>
          !value || value.trim().length >= 3 || 'Informe pelo menos 3 caracteres.',
        cnpj: (value) => {
          if (!value) return true
          const numbers = value.replace(/\D/g, '')
          return numbers.length === 0 || numbers.length === 14 || 'CNPJ deve ter 14 dígitos.'
        },
      },
    }
  },
  computed: {
    modalTitle() {
      return this.supplier ? 'Editar fornecedor' : 'Novo fornecedor'
    },
    submitLabel() {
      return this.supplier ? 'Salvar alterações' : 'Salvar fornecedor'
    },
  },
  watch: {
    modelValue(value) {
      if (value) {
        this.populateForm()
      } else {
        this.resetForm()
      }
    },
    supplier: {
      deep: true,
      handler() {
        if (this.modelValue) {
          this.populateForm()
        }
      },
    },
  },
  methods: {
    applyCnpjMask(event) {
      let value = event.target.value.replace(/\D/g, '')

      if (value.length <= 14) {
        value = value.replace(/(\d{2})(\d)/, '$1.$2')
        value = value.replace(/(\d{3})(\d)/, '$1.$2')
        value = value.replace(/(\d{3})(\d)/, '$1/$2')
        value = value.replace(/(\d{4})(\d{1,2})$/, '$1-$2')
      }

      this.form.document = value
    },
    closeDialog() {
      this.$emit('update:model-value', false)
    },
    async submitForm() {
      const { valid } = await this.$refs.formRef.validate()
      if (!valid) {
        return
      }

      this.$emit('save', {
        name: this.form.name.trim(),
        document: this.form.document.trim(),
      })
    },
    resetForm() {
      this.form.name = ''
      this.form.document = ''
      this.$refs.formRef?.resetValidation()
    },
    populateForm() {
      if (!this.supplier) {
        this.resetForm()
        return
      }

      this.form.name = this.supplier.name || ''

      // Apply CNPJ mask to existing document
      const doc = this.supplier.document || ''
      const numbers = doc.replace(/\D/g, '')
      if (numbers.length === 14) {
        this.form.document = numbers.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, '$1.$2.$3/$4-$5')
      } else {
        this.form.document = doc
      }

      this.$refs.formRef?.resetValidation()
    },
  },
}
</script>

<style scoped>
.supplier-modal {
  border-radius: 2px;
}
</style>
