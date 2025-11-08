# 🧪 Desafio Técnico – Laravel + Vue

Bem-vindo(a)! 👋  
Este desafio tem como objetivo avaliar suas habilidades práticas em Laravel (backend) e Vue (frontend).

## 📌 Contexto
Você foi contratado para implementar funcionalidades de um ERP de estoque.  
O sistema precisa permitir cadastrar produtos, registrar compras e vendas, controlar estoque e calcular lucro.

## 🎯 Objetivos do desafio
- Criar cadastro de produtos.
- Implementar compra de produtos (entrada de estoque e atualização do custo médio).
- Implementar venda de produtos (saída de estoque, cálculo de receita e lucro).
- Criar telas em Vue para gerenciar produtos, compras e vendas.

## 🛠️ Backend – Laravel

### Produtos
**Cadastrar produto**

- Endpoint: `POST /api/produtos`
- Campos:
  - `nome` (obrigatório, mínimo 3 caracteres)
  - `preco_venda` (valor sugerido de venda, deve ser positivo)
  - `estoque_inicial = 0`

**Listar produtos**

- Endpoint: `GET /api/produtos`
- Deve retornar: `id`, `nome`, `custo_medio`, `preco_venda` e estoque atual.

### Compras
**Registrar compra**

- Endpoint: `POST /api/compras`
- Payload:

```json
{
  "fornecedor": "Fornecedor X",
  "produtos": [
    { "id": 1, "quantidade": 50, "preco_unitario": 20 },
    { "id": 2, "quantidade": 30, "preco_unitario": 10 }
  ]
}
```

- Regras:
  - Atualizar estoque (entrada).
  - Atualizar custo médio do produto.

### 💰 Vendas
**Registrar venda**

- Endpoint: `POST /api/vendas`
- Payload:

```json
{
  "cliente": "Fulano da Silva",
  "produtos": [
    { "id": 1, "quantidade": 2, "preco_unitario": 50 },
    { "id": 3, "quantidade": 1, "preco_unitario": 100 }
  ]
}
```

- Regras:
  - Validar estoque suficiente.
  - Baixar estoque (saída).
  - Calcular lucro da venda.
  - Retornar no JSON o total da venda e o lucro calculado.

**Cancelar venda (opcional)**

- Deve reverter o estoque.

## 💻 Frontend – Vue

Implemente as seguintes telas:

- **Cadastro de produto:** formulário com nome e preço de venda sugerido; mostrar lista de produtos com custo médio, preço e estoque.
- **Cadastro de compra:** formulário para adicionar produtos, quantidades e preço unitário; atualizar estoque e custo médio.
- **Cadastro de venda:** formulário para selecionar produtos e quantidades; mostrar total da venda e lucro estimado; exibir mensagens de sucesso ou erro (por exemplo, “Estoque insuficiente”).

## ⚡ Diferenciais
- Tela para listar todas as vendas e compras.
