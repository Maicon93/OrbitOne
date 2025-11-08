# Frontend

# Stack
Vue 3 - Vite
Vuetify


# Estrutura de pastas
frontend/src/components/ tem os componentes reutilizáveis separados por contexto (customers, products, suppliers, etc).

Tem uma pasta common/ com o AppDialog que é usado em todos os modais, e layout/ com o sidebar e toolbar.

frontend/src/views/ são as páginas principais, tipo ProductDashboard, SaleReport, etc..

frontend/src/services/ concentra toda comunicação com a API. Cada recurso tem seu arquivo (productService.js, customerService.js).

frontend/src/plugins/ tem as configurações do Vuetify e do Axios, incluindo os interceptores.


# Componentes reutilizáveis
Criei o AppDialog.vue pra evitar repetir código de modal em todo lugar.

Os modais de formulário (CustomerModal, ProductModal, etc) também são componentes separados porque:
- O código de listagem não fica misturado com código de formulário
- Dá pra reutilizar os modais em contextos diferentes se precisar
- Validação fica toda isolada dentro do modal
- Fica mais fácil de entender o que cada arquivo faz

# Camada de services
Os componentes não fazem axios.get() ou axios.post() direto. Tudo passa pelos arquivos em services/. Por exemplo:

productService.js exporta fetchProducts(), createProduct(), updateProduct(), deleteProduct().

Isso é bom porque:
- Se a API mudar, só mexe nos services
- Os componentes não precisam saber se a resposta vem de data.products ou data.data.products
- Mapeamento de snake_case (API) pra camelCase (Vue) fica centralizado
- Facilita mockar dados nos testes


# Interceptores do Axios

Tem dois interceptores configurados em plugins/axios.js:
Um pra sucesso: se a API retorna um campo "message", o interceptor já exibe o toast automaticamente.

Outro pra erro: mapeia código HTTP (400, 401, 404, 500) pra mensagem em português. Por exemplo, 404 vira "Recurso não encontrado", 500 vira "Erro no servidor".

Com isso os componentes não precisam ficar chamando toast.success() ou toast.error() em todo lugar. O feedback é automático.


# Padronização
Todos os inputs tem variant="outlined" e density="compact" pra interface ficar consistente e ocupar menos espaço vertical.

Máscaras de CPF (clientes) e CNPJ (fornecedores) são aplicadas durante a digitação com métodos applyCpfMask() e applyCnpjMask(). O valor formatado é salvo no banco mesmo, pra facilitar exibição nas listagens.


# Fluxo típico
Usuário clica em "Salvar" no modal → Componente chama createProduct() do service → Service faz o POST com axios → Interceptor pega a resposta e mostra o toast → Componente recebe os dados e fecha o modal → Listagem é atualizada.


# Por que Vue 3
Conheço muito bem, além de ser muito fã desse framework.
A reatividade é simples de entender e o Vuetify 3 tem componentes prontos que economizam tempo.
A Composition API ajuda mas nesse projeto mantive Options API por gostar dessa estrutura.


# Por que separar modais
Dashboard com 200 linhas de listagem + 150 linhas de formulário vira uma bagunça.
Separando, cada arquivo tem um propósito claro: um cuida da tabela, outro cuida do form.


# Convenções
Componentes Vue seguem essa ordem: name, components, inject, props, data, computed, methods, watch, mounted. Sempre uma linha em branco entre cada seção e entre os métodos.

Erros não precisam de catch vazio. Se não tem lógica no finally, nem o try é necessário. O interceptor já cuida de tudo.


# Funcionalidades
Tem CRUD completo pra produtos, clientes, fornecedores, compras e vendas. Três relatórios: um de produtos (com margem de lucro), um de compras filtrado por fornecedor/data, e um de vendas filtrado por cliente/data.

Toasts aparecem automaticamente pra tudo. Botões mostram loading enquanto processa. Exclusões pedem confirmação antes de deletar.
