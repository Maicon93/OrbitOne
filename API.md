# API

# Stack
Laravel 11 - PHP 8.2
MySQL 8.0


# Estrutura de pastas
api/app/Http/Controllers/ tem os controllers que recebem as requisições HTTP. Todos herdam de BaseApiController que padroniza as respostas.

api/app/Services/ concentra toda lógica de negócio. Controllers só validam entrada e chamam os services.

api/app/Repositories/ faz acesso direto ao banco. Services não usam Models direto, sempre passam pelos repositories.


# Arquitetura em camadas
A API segue o padrão Repository → Service → Controller.

Controller recebe a request, valida os dados com FormRequest, chama o service e retorna resposta padronizada.

Service tem a lógica de negócio: calcular estoque, calcular custo médio, validar exclusões, calcular lucro.

Repository faz queries no banco: buscar, criar, atualizar, deletar, incrementar estoque, decrementar estoque.

Isso foi feito porque:
- Controller fica limpo, só recebe e devolve dados
- Service pode ser testado isoladamente sem depender de HTTP
- Repository centraliza queries complexas
- Se mudar o banco (improvável, mas vai que), só mexe nos repositories


# Respostas padronizadas
Sucesso sempre retorna { data: {}, message?: string }

Se tem message, o frontend exibe toast automático.

Erro sempre retorna { message: string } com status HTTP apropriado (400, 404, 422, 500).

O frontend mapeia esses status pra mensagens amigáveis.



# Por que Laravel
Framework maduro com ORM (Eloquent) que simplifica queries e relacionamentos. Migrações facilitam versionamento do banco. A estrutura MVC (ou nesse caso, RMSC) deixa tudo bem organizado.


# Por que separar em camadas
Controller com 500 linhas de lógica de negócio vira impossível de manter. Separando, cada arquivo tem responsabilidade clara: controller valida, service processa, repository consulta.


# Convenções
Controllers só retornam responseOk, responseCreated ou responseError. Nunca return response()->json() direto.

Services recebem dados primitivos (int, string, array), não recebem Request. Isso facilita testar.

Repositories retornam arrays, não retornam Models. O método toArray() padroniza a conversão.

Sempre usar transações quando operação envolve múltiplas tabelas (ex: criar venda cria sale + sale_items).
