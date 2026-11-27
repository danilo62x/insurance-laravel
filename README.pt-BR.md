# Seguros / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Plataforma de seguradora/corretora em Laravel 11 + Tailwind: site público (produtos de seguro, cotação) e área do corretor com dashboard (apólices, prêmio, sinistros, renovações), apólices, cotações (pipeline), sinistros (claims), segurados e financeiro. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Apólices com status, prêmio e parcelas
- Cotações em pipeline + converter em apólice
- Sinistros (claims) com timeline de status
- Dashboard: prêmio, sinistralidade, renovações
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Produtos: Auto, vida, residencial…
- Cotações: Pipeline e conversão
- Sinistros: Timeline de status
- Dashboard: Prêmio e renovações

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `corretor@seguros.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/insurance-react
- Vue 3: https://github.com/danilo62x/insurance-vue3
- Angular 19: https://github.com/danilo62x/insurance-angular
- HTML estático: https://github.com/danilo62x/insurance-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
