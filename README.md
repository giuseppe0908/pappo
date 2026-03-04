# Pappo

Applicazione Laravel con frontend Blade + Vue 2 compilato con Laravel Mix.

## Requisiti

- PHP `^8.1` (consigliato 8.1/8.2 per compatibilita con dipendenze legacy)
- Composer
- Node.js + npm
- MySQL

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configura le variabili database e servizi nel file `.env`.

## Database

```bash
php artisan migrate
php artisan db:seed
```

## Avvio sviluppo

Terminale 1:

```bash
php artisan serve
```

Terminale 2:

```bash
npm run dev
```

## Build frontend

```bash
npm run build
```

## Qualita codice

Backend:

```bash
find app config routes tests database -name '*.php' -print0 | xargs -0 -n1 php -l
vendor/bin/phpunit tests/Unit --colors=never
```

Frontend:

```bash
npm run lint
npm run test
```

## Note operative

- Il flusso checkout usa endpoint web (`orders.store`) e API (`/api/*`) in parallelo.
- Per produzione, imposta sempre credenziali e chiavi su variabili ambiente.
- Contratto API aggiornato: `docs/api-contract.md`.
