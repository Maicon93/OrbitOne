<template>
  <v-dialog
    v-model="dialog"
    :width="options.width"
    :style="{ zIndex: options.zIndex }"
    persistent
    @keyup.enter="agree"
    @keyup.esc="cancel"
  >
    <v-card class="confirm-dialog">
      <v-card-title class="text-subtitle-1 font-weight-bold">
        {{ title }}
      </v-card-title>

      <v-card-text class="text-body-2">
        {{ message }}
      </v-card-text>

      <v-card-actions class="justify-end">
        <v-btn variant="text" @click="cancel">
          Cancelar
        </v-btn>
        <v-btn color="primary" @click="agree">
          Confirmar
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
export default {
  data: () => ({
    dialog: false,
    resolve: null,
    message: null,
    title: 'Confirmação',
    options: {
      width: 400,
      zIndex: 9999
    }
  }),

  methods: {
    open(message, options = {}) {
      this.dialog = true;
      this.message = message;
      this.options = Object.assign(this.options, options);

      return new Promise((resolve) => {
        this.resolve = resolve;
      });
    },

    agree() {
      this.resolve(true);
      this.dialog = false;
    },

    cancel() {
      this.resolve(false);
      this.dialog = false;
    }
  }
};
</script>
