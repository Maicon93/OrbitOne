# API Laravel + Docker

Projeto Laravel limpo (sem autenticação, filas ou mailers) servido via Docker Compose com PHP-FPM, Nginx e MySQL 8. Inclui Laravel Telescope para inspeção de requests/logs.

## Pré-requisitos

- Docker 24+ e Docker Compose Plugin 2+
- Porta `8080` livre para a API/Nginx
- Porta `3307` livre para o MySQL do Compose

## Configuração inicial

**Importante:** O `APP_KEY` será gerado automaticamente no primeiro `php artisan key:generate`.

## Como rodar

### 1. Instalação rápida (recomendado)

Use o script de instalação que configura tudo automaticamente:

```bash
./install
```

Este script irá:
- ✅ Construir as imagens Docker
- ✅ Iniciar os containers
- ✅ Aguardar o MySQL ficar pronto
- ✅ Instalar dependências do Composer
- ✅ Gerar a chave da aplicação
- ✅ Executar as migrations
- ✅ Popular o banco com dados de exemplo

### 2. Gerenciamento do projeto

```bash
./install   # Instala e configura tudo pela primeira vez
./setup     # Sobe o projeto (containers)
./teardown  # Derruba o projeto (para containers)
```

**Acessar no navegador:**
- **API**: http://localhost:8080/api/ping
- **Telescope**: http://localhost:8080/telescope
- **Frontend (se estiver rodando)**: http://localhost:5173


## Documentação detalhada
Para entender a arquitetura, decisões técnicas e convenções de cada parte do projeto:

- **[API.md](./API.md)** - Documentação completa da API Laravel (camadas, repositories, services,
- **[FRONTEND.md](./FRONTEND.md)** - Documentação completa do Frontend Vue 3 (componentes, services, interceptores, padrões)
