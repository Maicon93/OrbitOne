# Project Guidelines

## Overview
- Toda colaboração deve seguir estas diretrizes para garantir consistência e qualidade do projeto.
- Sempre mantenha o foco em código limpo, simples e alinhado com os padrões descritos aqui.

## Stack e Princípios Gerais
- **API de Componentes:** use exclusivamente a Options API (`export default { ... }`). Componentes escritos em `<script setup>` não são permitidos.
- **Linguagem:** utilize apenas JavaScript. TypeScript não faz parte do escopo deste projeto.
- **Estilo de Código:** mantenha imports organizados (bibliotecas antes de módulos locais), utilize `const` sempre que possível e prefira funções puras.

## Estrutura de Componentes
- Crie componentes em arquivos `.vue` com as seções `template`, `script` (Options API) e `style`.
- Documente propriedades, emits e dependências relevantes usando comentários curtos quando necessário.
- Reaproveite componentes através de camadas de apresentação (`components/`) e páginas (`views/`).
- Priorize componentização: extraia blocos reutilizáveis para componentes dedicados sempre que houver repetição ou possibilidade de reutilização futura.

## Gerenciamento de Estado
- Utilize Pinia somente quando o estado global for indispensável. Priorize estados locais e composição via props/emits.
- Ao introduzir um novo store Pinia, documente claramente a motivação e mantenha o escopo enxuto.

## Chamadas HTTP
- Todas as requisições devem passar por uma camada de abstração em `src/services/`.
- Cada serviço deve exportar funções descritivas (ex.: `fetchCharacters`, `createQuest`), utilizando a instância do Axios providenciada pelo plugin.
- Trate erros nessa camada, convertendo-os para respostas previsíveis antes de propagá-los.

## Internacionalização
- Centralize traduções em `src/locales/` com um arquivo por idioma.
- Use chaves semânticas (`home.title`, `auth.loginButton`) e evite duplicação.
- Sempre adicione traduções simultaneamente em todos os idiomas suportados.

## Fluxo de Trabalho
- Antes de abrir um PR, rode `npm run build` e garanta que o aviso do Node não evoluiu para erro.
- Escreva commits pequenos, com mensagens imperativas (ex.: `Add quest service abstraction`).
- Atualize documentação e traduções quando adicionar funcionalidades que impactem o usuário.
- Arquitetura backend (Node/Express):
  - `routes/` apenas define caminhos e vincula controllers.
  - `controllers/` tratam `Request/Response` e repassam para `services/`.
  - `services/` concentram regras de negócio e chamam `repositories/`.
  - `repositories/` são a abstração de acesso a dados (TypeORM) e não possuem regra de negócio.
  - `entities/` representam o modelo persistido.

## Estilos e UI
- Configure layouts e componentes através do Vuetify. Evite estilos in-line ou CSS não escopado quando existirem utilitários do framework.
- Use ícones da biblioteca Material Design (`@mdi/font`).
- Garanta suporte ao modo claro/escuro utilizando o tema global do Vuetify e mantenha o toggle acessível na interface principal.
- Todo componente deve considerar responsividade mobile-first; valide layouts em telas menores antes de otimizar para desktop.

## Boas Práticas Adicionais
- Mantenha o `.env` documentado e nunca commit informações sensíveis.
- Prefira funções puras e evite efeitos colaterais inesperados dentro dos componentes.
- Revisões de código devem focar em clareza, performance e aderência a este guideline.
