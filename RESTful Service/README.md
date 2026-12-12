# RESTful Service — Produtos

API REST para cadastrar, consultar, atualizar e remover produtos. Requer Node.js 20 ou superior e não usa dependências externas. Os dados ficam em `data/products.json`, criado na primeira execução.

## Executar

```bash
npm start
```

A API fica em `http://localhost:3000`. Para alterar a porta, defina a variável de ambiente `PORT`.

## Rotas

| Método | Rota | Ação |
| --- | --- | --- |
| GET | `/api/products` | Lista produtos; aceita `?search=texto` |
| GET | `/api/products/:id` | Consulta um produto |
| POST | `/api/products` | Cria um produto |
| PUT | `/api/products/:id` | Substitui os campos do produto |
| PATCH | `/api/products/:id` | Atualiza parcialmente o produto |
| DELETE | `/api/products/:id` | Remove um produto |

O corpo de criação e substituição usa `name` (texto), `price` (número não negativo), `stock` (inteiro não negativo) e `description` (texto opcional). A API retorna JSON e usa os códigos HTTP apropriados, incluindo `201` ao criar, `204` ao remover, `400` para dados inválidos e `404` quando o produto não existe.

## Exemplo

```bash
curl -X POST http://localhost:3000/api/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Caderno","description":"Capa dura","price":19.9,"stock":25}'
```
