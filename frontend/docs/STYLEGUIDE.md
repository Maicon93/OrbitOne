# Style Guide

## Convenções Gerais
- Siga as regras descritas no [Project Guidelines](./PROJECT_GUIDELINES.md); este documento aprofunda os padrões de escrita de código.
- Utilize apenas JavaScript (sem TypeScript) e a Options API.
- Prefira código declarativo e funções pequenas; extraia helpers para arquivos dedicados quando necessário.

## Nomenclatura
- **Componentes Vue:** PascalCase (`CharacterList.vue`, `QuestCard.vue`).
- **Arquivos utilitários e serviços:** camelCase (`formatDate.js`, `questService.js`).
- **Stores Pinia (quando inevitáveis):** use o prefixo `use` + nome em PascalCase (`useUserStore`), definido em `src/stores/`.
- **Constantes:** UPPER_SNAKE_CASE apenas se realmente imutáveis e globais.

## Componentes Vue (Options API)
- Estrutura padrão:
  ```vue
  <template>...</template>
  <script>
  export default {
    name: 'ComponentName',
    props: { ... },
    computed: { ... },
    watch: { ... },
    data() { return { ... } },
    methods: { ... },
    mounted() { ... },
  }
  </script>
  <style scoped>...</style>
  ```
- Garanta que `name` esteja sempre presente; use-o para depuração e Vue DevTools.
- Em `props`, defina `type`, `required` e `default` apropriados.
- Prefira `computed` para derivar dados de `data` ou `props`.
- Multiplique componentes complexos em subcomponentes menores sempre que possível.
- Foque em componentização e reaproveitamento: evite duplicação de markup ou lógica extraindo componentes genéricos parametrizáveis.

## Templates
- Use `v-if`/`v-else-if`/`v-else` com parcimônia; quando possível, extraia lógica para computed.
- Evite lógica complexa dentro de interpolação; delegue para computed ou helpers.
- Utilize `key` informativos em `v-for` (`:key="quest.id"`).
- Prefira componentes Vuetify a elementos HTML puros, mantendo consistência visual.

## Estilos
- Use `style scoped` em componentes. Quando estilos globais forem necessários, centralize-os em `src/assets/`.
- Prefira variáveis e utilitários do Vuetify. Se precisar de CSS customizado, utilize classes semanticamente nomeadas.
- Evite estilos inline; use classes com nomes descritivos (`class="quest-card__header"`).
- Ofereça toggle claro/escuro reutilizando o sistema de temas do Vuetify e persistindo a preferência do usuário quando apropriado.
- Desenvolva sempre com abordagem mobile-first, garantindo que componentes, espaçamentos e tipografia se adaptem a larguras reduzidas antes de expandir para telas maiores.

## Serviços e HTTP
- Cada arquivo em `src/services/` deve exportar funções focadas em uma entidade.
- Utilize a instância Axios provida pelo plugin (`import axiosService from '@/services/axiosService'` ou `inject` conforme padrão definido).
- Converta respostas da API para formatos usados pela UI dentro da camada de serviço.
- Registre e trate erros nessa camada, evitando que vazem para os componentes sem tratamento.

## Internacionalização
- Novas chaves devem seguir o padrão `area.descrição`. Ex.: `quests.filters.reset`.
- Traduções devem ser adicionadas em todos os arquivos dentro de `src/locales/`.
- Não coloque strings literais em templates ou scripts; use `$t` ou `this.$t`.

## Formatação e Imports
- Execute `npm run build` periodicamente para garantir ausência de erros de bundler.
- Imports sempre no topo do arquivo; ordem sugerida:
  1. Bibliotecas externas.
  2. Vue/Vuetify.
  3. Serviços, utilitários, stores.
  4. Componentes locais.
- Evite imports relativos complexos; use alias `@` para caminhos dentro de `src`.

## Comentários e Documentação
- Adicione comentários apenas quando a intenção não for óbvia.
- Documente edge cases, contratos de serviço e decisões arquiteturais relevantes dentro de `docs/`.
- Para código backend, mantenha a separação de camadas: rotas → controllers → services → repositories → entities. Cada camada deve ter responsabilidade única.
- Use o plugin global de confirmação (`this.$confirm`) para ações destrutivas; nunca utilize `window.confirm`/`alert`.
