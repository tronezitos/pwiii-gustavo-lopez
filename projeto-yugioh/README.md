# GOAT Archive — Yu-Gi-Oh! TCG (2005)

Aplicação Laravel 12 + PHP 8.2+ + Blade para pesquisar o card pool histórico do formato GOAT. Utiliza MySQL para persistir as cartas e suas informações; busca e filtros são servidos localmente pelo banco, sem chamar a API externa a cada consulta.

## Recorte histórico e fontes

O projeto segue a referência histórica publicada pelo [Goat Format: History & Banlist](https://beta.goatformat.com/learn/goat-format-history): card pool até The Lost Millennium, com os promos da época descritos pela fonte. Cybernetic Revolution e Exarion Universe não fazem parte desse recorte. A página de [cartas do Goat Format](https://beta.goatformat.com/cards) lista cerca de 1.705 cartas legais nesse card pool.

A filtragem usa os slugs da lista paginada de cartas do [Goat Format](https://beta.goatformat.com/cards) como allowlist histórica. A [YGOPRODeck API v7](https://ygoprodeck.com/api-guide/) é consultada em páginas pequenas para obter imagens, texto, atributos e estatísticas; cada nome é cruzado com a allowlist e qualquer carta fora dela é descartada. A allowlist é armazenada em cache por um dia. A operação aborta se não extrair exatamente a quantidade de nomes anunciada pela lista ou se menos de 99% puderem ser cruzados com a API. O filtro `banlist=goat` não é usado como critério de entrada: a lista de banimentos controla cópias permitidas, não a disponibilidade histórica da carta. Os cards da API não são tratados como dados oficiais da Konami.

## Requisitos

- PHP 8.2 ou superior, Composer e extensões comuns do Laravel (incluindo `pdo_mysql`, `curl`, `mbstring`, `openssl` e `fileinfo`).
- MySQL 8+ ou MariaDB compatível.
- Node.js 20+ e npm para compilar CSS/JS.

## Instalação e execução

```bash
composer install
Copy-Item .env.example .env
php artisan key:generate
npm ci
npm run build
```

Inicie o serviço MySQL local e crie o banco `yugioh_goat` (por exemplo, no cliente `mysql`):

```sql
CREATE DATABASE yugioh_goat CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

No Windows, confira o serviço com `Get-Service *mysql*` e inicie o nome exibido, por exemplo `Start-Service MySQL80`. Se nenhum serviço existir, instale um servidor MySQL/MariaDB antes de continuar. Ajuste `DB_HOST`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` no `.env`. Para desenvolvimento local, mantenha `SESSION_DRIVER=file`, `CACHE_STORE=file` e `QUEUE_CONNECTION=sync`; assim sessões e cache não dependem de tabelas extras. Configure também o e-mail administrativo e uma senha em hash bcrypt:

```bash
php -r "echo password_hash('troque-esta-senha', PASSWORD_BCRYPT), PHP_EOL;"
```

Coloque o resultado em `YUGIOH_ADMIN_PASSWORD_HASH` e ajuste `YUGIOH_ADMIN_EMAIL`. Limpe a configuração em cache e então rode:

```bash
php artisan config:clear
php artisan migrate
php artisan storage:link
php artisan goat:sync
php artisan serve
```

Acesse `http://127.0.0.1:8000`; a administração fica em `/admin/login`. No painel, a sincronização pode ser executada novamente; o botão usa o mesmo comando `goat:sync`.

Se `php artisan migrate` informar `SQLSTATE[HY000] [2002]`, o Laravel não alcançou o servidor MySQL. Inicie o serviço, confirme que `127.0.0.1:3306` está acessível e confira as credenciais do `.env` antes de repetir a migração. A mensagem do servidor embutido sobre `PHP_CLI_SERVER_WORKERS` pode ser evitada removendo essa variável do `.env` local.

## Funcionalidades

- Página inicial editorial escura com busca e cartas em destaque.
- Catálogo paginado com busca por nome e filtros combináveis por categoria, tipo, atributo, nível e subtipo de monstro.
- Página de detalhes com campos condicionais, texto, ID externo, origem e data TCG quando disponível.
- Painel administrativo com autenticação própria via sessão, limitação de tentativas no login, CRUD e atualização de imagens. A inclusão manual busca pelo ID na mesma fonte e só aceita cartas marcadas como GOAT.
- Migrations MySQL com identificador externo único e índices de busca. As imagens são cacheadas em `storage/app/public/cards` durante a sincronização, para que o site não faça hotlink ao CDN em cada visita.

## Testes

```bash
php artisan test
npm run build
```

O conjunto de testes usa SQLite em memória (definido em `phpunit.xml`) e não precisa de um servidor MySQL. A sincronização de produção requer acesso à internet e ao MySQL configurado.
