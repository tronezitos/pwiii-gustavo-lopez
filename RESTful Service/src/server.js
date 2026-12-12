import { createServer } from 'node:http';
import { randomUUID } from 'node:crypto';
import { readFile, writeFile, mkdir } from 'node:fs/promises';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const dataFile = join(dirname(fileURLToPath(import.meta.url)), '..', 'data', 'products.json');
const port = Number(process.env.PORT) || 3000;

async function loadProducts() {
  try {
    return JSON.parse(await readFile(dataFile, 'utf8'));
  } catch (error) {
    if (error.code !== 'ENOENT') throw error;
    await mkdir(dirname(dataFile), { recursive: true });
    await writeFile(dataFile, '[]\n');
    return [];
  }
}

async function saveProducts(products) {
  await writeFile(dataFile, `${JSON.stringify(products, null, 2)}\n`);
}

function send(response, status, body) {
  response.writeHead(status, {
    'Content-Type': 'application/json; charset=utf-8',
    'Access-Control-Allow-Origin': '*',
    'Access-Control-Allow-Methods': 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
    'Access-Control-Allow-Headers': 'Content-Type',
  });
  response.end(body === undefined ? '' : JSON.stringify(body));
}

async function readBody(request) {
  let raw = '';
  for await (const chunk of request) {
    raw += chunk;
    if (raw.length > 1_000_000) throw Object.assign(new Error('Corpo da requisição muito grande.'), { status: 413 });
  }
  try {
    return JSON.parse(raw || '{}');
  } catch {
    throw Object.assign(new Error('JSON inválido.'), { status: 400 });
  }
}

function validateProduct(input, partial = false) {
  if (!input || typeof input !== 'object' || Array.isArray(input)) return 'O corpo deve ser um objeto JSON.';
  const allowed = ['name', 'description', 'price', 'stock'];
  const unknown = Object.keys(input).filter((key) => !allowed.includes(key));
  if (unknown.length) return `Campo(s) não permitido(s): ${unknown.join(', ')}.`;
  if (!partial || 'name' in input) {
    if (typeof input.name !== 'string' || !input.name.trim()) return 'name é obrigatório e deve ser um texto não vazio.';
  }
  if ('description' in input && typeof input.description !== 'string') return 'description deve ser um texto.';
  if (!partial || 'price' in input) {
    if (typeof input.price !== 'number' || !Number.isFinite(input.price) || input.price < 0) return 'price é obrigatório e deve ser um número maior ou igual a zero.';
  }
  if (!partial || 'stock' in input) {
    if (!Number.isInteger(input.stock) || input.stock < 0) return 'stock é obrigatório e deve ser um inteiro maior ou igual a zero.';
  }
  return null;
}

const server = createServer(async (request, response) => {
  if (request.method === 'OPTIONS') return send(response, 204);
  const url = new URL(request.url, `http://${request.headers.host || 'localhost'}`);
  const segments = url.pathname.split('/').filter(Boolean);
  if (segments[0] !== 'api' || segments[1] !== 'products' || segments.length > 3) {
    return send(response, 404, { error: 'Rota não encontrada.' });
  }

  try {
    const products = await loadProducts();
    const id = segments[2];
    if (request.method === 'GET' && !id) {
      const search = (url.searchParams.get('search') || '').toLocaleLowerCase('pt-BR');
      const filtered = products.filter((product) => product.name.toLocaleLowerCase('pt-BR').includes(search));
      return send(response, 200, { data: filtered, total: filtered.length });
    }
    if (request.method === 'POST' && !id) {
      const body = await readBody(request);
      const error = validateProduct(body);
      if (error) return send(response, 400, { error });
      const product = {
        id: randomUUID(), name: body.name.trim(), description: body.description?.trim() || '',
        price: body.price, stock: body.stock,
        createdAt: new Date().toISOString(), updatedAt: new Date().toISOString(),
      };
      products.push(product);
      await saveProducts(products);
      return send(response, 201, product);
    }
    if (!id) return send(response, 405, { error: 'Método não permitido para esta rota.' });
    const index = products.findIndex((product) => product.id === id);
    if (index < 0) return send(response, 404, { error: 'Produto não encontrado.' });
    if (request.method === 'GET') return send(response, 200, products[index]);
    if (request.method === 'PUT' || request.method === 'PATCH') {
      const body = await readBody(request);
      const partial = request.method === 'PATCH';
      const error = validateProduct(body, partial);
      if (error) return send(response, 400, { error });
      const current = products[index];
      products[index] = {
        ...current, ...body,
        ...(typeof body.name === 'string' ? { name: body.name.trim() } : {}),
        ...(typeof body.description === 'string' ? { description: body.description.trim() } : {}),
        updatedAt: new Date().toISOString(),
      };
      await saveProducts(products);
      return send(response, 200, products[index]);
    }
    if (request.method === 'DELETE') {
      products.splice(index, 1);
      await saveProducts(products);
      return send(response, 204);
    }
    return send(response, 405, { error: 'Método não permitido.' });
  } catch (error) {
    return send(response, error.status || 500, { error: error.status ? error.message : 'Erro interno do servidor.' });
  }
});

server.listen(port, () => console.log(`API de produtos disponível em http://localhost:${port}`));
