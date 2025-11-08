<template>
  <v-app class="app-shell">
    <app-toolbar @toggle-drawer="drawer = !drawer" />

    <app-sidebar
      :model-value="drawer"
      @update:model-value="drawer = $event"
      :active-route="$route.path"
      user-name="Maicon"
      user-avatar="/src/assets/avatar.jpg"
    />

    <v-main class="app-main">
      <v-container fluid class="app-container py-6">
        <router-view />
      </v-container>
    </v-main>

    <ConfirmDialog ref="confirmDialog" />
  </v-app>
</template>

<script>
import AppToolbar from '@/components/layout/AppToolbar.vue'
import AppSidebar from '@/components/layout/AppSidebar.vue'
import ConfirmDialog from '@/components/layout/ConfirmDialog.vue'

export default {
  name: 'App',
  components: {
    AppToolbar,
    AppSidebar,
    ConfirmDialog,
  },

  provide() {
    return {
      $confirm: this.confirm
    };
  },

  data() {
    return {
      drawer: true,
    }
  },
  watch: {
    '$route.path'() {
      if (window.innerWidth < 960) {
        this.drawer = false
      }
    },
  },

  methods: {
    confirm(title, message, options = {}) {
      return this.$refs.confirmDialog.open(title, message, options);
    }
  },
}
</script>

<style scoped>
.app-shell {
  min-height: 100vh;
}

.app-main {
  min-height: calc(100vh - 64px);
}

.app-container {
  background: transparent;
}
</style>
