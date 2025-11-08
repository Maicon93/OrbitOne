<template>
  <v-navigation-drawer
    app
    :model-value="modelValue"
    @update:model-value="$emit('update:modelValue', $event)"
    class="app-sidebar"
    color="sidebar-bg"
    width="260"
    location="left"
    :permanent="$vuetify.display.mdAndUp"
    :temporary="$vuetify.display.smAndDown"
  >
    <div class="sidebar-user">
      <v-avatar
        size="52"
        class="sidebar-user__avatar"
      >
        <v-img
          v-if="userAvatar"
          :src="userAvatar"
          alt="Avatar do usuário"
          cover
        />
        <span v-else class="sidebar-user__initials">
          {{ userInitials }}
        </span>
      </v-avatar>
      <div class="sidebar-user__info">
        <span class="sidebar-user__label">Usuário</span>
        <span class="sidebar-user__name">
          {{ userName }}
        </span>
      </div>
    </div>

    <v-list nav density="comfortable" class="sidebar-list">
      <v-list-subheader class="text-uppercase sidebar-subheader">
        Menu
      </v-list-subheader>
      <template v-for="item in menuItems" :key="item.title">
        <v-list-group
          v-if="item.children?.length"
          :model-value="getGroupState(item.title)"
          @update:model-value="setGroupOpen(item.title, $event)"
        >
          <template #activator="{ props }">
            <v-list-item v-bind="props" class="sidebar-item">
              <template #prepend>
                <v-icon color="sidebar-text">
                  {{ item.icon }}
                </v-icon>
              </template>
              <v-list-item-title class="text-body-2 font-weight-medium sidebar-item-title">
                {{ item.title }}
              </v-list-item-title>
            </v-list-item>
          </template>

          <v-list-item
            v-for="child in item.children"
            :key="child.to"
            :to="child.to"
            :active="activeRoute === child.to"
            color="sidebar-active"
            class="pl-8 sidebar-item"
            link
          >
            <template #prepend>
              <v-icon color="sidebar-text-secondary">
                {{ child.icon }}
              </v-icon>
            </template>
            <v-list-item-title class="text-body-2 font-weight-medium sidebar-item-title">
              {{ child.title }}
            </v-list-item-title>
          </v-list-item>
        </v-list-group>

        <v-list-item
          v-else
          :key="item.to"
          :to="item.to"
          :active="activeRoute === item.to"
          color="sidebar-active"
          class="sidebar-item"
          link
        >
          <template #prepend>
            <v-icon color="sidebar-text">
              {{ item.icon }}
            </v-icon>
          </template>
          <v-list-item-title class="text-body-2 font-weight-medium sidebar-item-title">
            {{ item.title }}
          </v-list-item-title>
        </v-list-item>
      </template>
    </v-list>
  </v-navigation-drawer>
</template>

<script>
export default {
  name: 'AppSidebar',
  props: {
    modelValue: {
      type: Boolean,
      default: true,
    },
    activeRoute: {
      type: String,
      default: '',
    },
    userName: {
      type: String,
      default: 'Usuário',
    },
    userAvatar: {
      type: String,
      default: '',
    },
  },
  data() {
    return {
      openGroups: {},
      menuItems: [
        { title: 'Produtos', to: '/products', icon: 'mdi-cube-outline' },
        { title: 'Clientes', to: '/customers', icon: 'mdi-account-multiple' },
        { title: 'Fornecedores', to: '/suppliers', icon: 'mdi-truck' },
        { title: 'Compras', to: '/compras', icon: 'mdi-cart-plus' },
        { title: 'Vendas', to: '/vendas', icon: 'mdi-cash-register' },
        {
          title: 'Relatórios',
          icon: 'mdi-file-chart',
          children: [
            { title: 'Produtos', to: '/relatorios/produtos', icon: 'mdi-cube-outline' },
            { title: 'Compras', to: '/relatorios/compras', icon: 'mdi-cart-arrow-down' },
            { title: 'Vendas', to: '/relatorios/vendas', icon: 'mdi-chart-line' },
          ],
        },
      ],
    }
  },
  watch: {
    activeRoute() {
      this.syncGroups()
    },
  },
  created() {
    this.syncGroups()
  },
  computed: {
    userInitials() {
      if (!this.userName) {
        return 'FN'
      }
      const parts = this.userName.trim().split(' ').filter(Boolean)
      if (parts.length === 1) {
        return parts[0].substring(0, 2).toUpperCase()
      }
      return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
    },
  },
  methods: {
    setGroupOpen(title, value) {
      this.openGroups = {
        ...this.openGroups,
        [title]: value,
      }
    },
    getGroupState(title) {
      return this.openGroups[title] ?? false
    },
    syncGroups() {
      const updated = { ...this.openGroups }
      this.menuItems.forEach((item) => {
        if (item.children?.length) {
          if (!(item.title in updated)) {
            updated[item.title] = false
          }
          if (item.children.some((child) => child.to === this.activeRoute)) {
            updated[item.title] = true
          }
        }
      })
      this.openGroups = updated
    },
  },
}
</script>

<style scoped>
.app-sidebar {
  border-right: none;
}

.sidebar-user {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 20px 20px 12px;
  border-bottom: 1px solid rgba(226, 232, 240, 0.6);
}

.sidebar-user__avatar {
  background-color: rgba(59, 130, 246, 0.12);
  color: #1e40af;
  font-weight: 600;
  letter-spacing: 0.5px;
}

.sidebar-user__initials {
  font-size: 1rem;
}

.sidebar-user__info {
  display: flex;
  flex-direction: column;
  line-height: 1.2;
}

.sidebar-user__label {
  font-size: 0.75rem;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  color: rgba(var(--v-theme-sidebar-text-secondary), 1);
}

.sidebar-user__name {
  font-size: 1rem;
  font-weight: 600;
  color: rgb(var(--v-theme-sidebar-text));
}

.sidebar-list {
  background: transparent;
}

.sidebar-subheader {
  color: rgb(var(--v-theme-sidebar-text)) !important;
  opacity: 0.7;
  font-size: 0.75rem;
  font-weight: 600;
  letter-spacing: 0.05em;
}

.sidebar-item {
  border-radius: 8px;
  margin: 4px 8px;
}

.sidebar-item-title {
  color: rgb(var(--v-theme-sidebar-text)) !important;
}

.sidebar-item:hover {
  background-color: rgba(255, 255, 255, 0.05) !important;
}

.sidebar-item:hover .sidebar-item-title {
  color: rgb(var(--v-theme-sidebar-text)) !important;
}

/* Item ativo mantém a mesma cor de fundo */
.v-list-item--active {
  background-color: rgba(255, 255, 255, 0.08) !important;
}

.v-list-item--active .sidebar-item-title {
  color: rgb(var(--v-theme-sidebar-text)) !important;
  font-weight: 600;
}

.v-list-item--active .v-icon {
  color: rgb(var(--v-theme-sidebar-text)) !important;
  opacity: 1;
}
</style>
