# Machinexas

Machinexas is a Laravel 13 application for financial education and manually recorded household budgeting. It is designed to help people understand everyday money concepts, organize income and expenses, set budgets and savings goals, and review clear summaries. It does not connect to banks, move money, assess credit, or provide regulated financial advice.

## Local setup

Requirements: PHP 8.4+, Composer, Node.js 22+, and npm.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Set `APP_URL` and the database credentials for your local environment in `.env`. SQLite is the default for local development; production uses the MySQL credentials configured by the cPanel deployment workflow.

## Deployment

Pushing to `main` deploys through the A1-CM cPanel toolkit. A manual workflow dispatch supports choosing the cPanel document root. The separate rollback workflow restores one of the retained releases. Both workflows target the GitHub `production` environment, run with PHP 8.4 and Node 22, and use the pinned toolkit revision `3af62f41e91306196a5117a1071f12c66c5e97c5`.

Configure these GitHub production environment values before a live deployment:

- Variables: `CPANEL_HOST`, `CPANEL_USERNAME`, `CPANEL_HOME`, `CPANEL_DOMAIN`, `CPANEL_DB_NAME`, `CPANEL_DB_USER`, `DB_HOST`, `DB_PORT`, `MAIL_PORT`, `MAIL_SCHEME`.
- Secrets: `CPANEL_API_TOKEN`, `MAIL_HOST`, `APP_ENV_EXTRA`; add `TOOLKIT_READ_TOKEN` if the repository's default token cannot read `A1-CM/.github`.

The deployment workflow sets `APP_URL=https://machinexas.net`, `PROJECT_SLUG=machinexas`, and `CPANEL_HEALTH_PATH=/up`. Configure the production PHP handler as PHP 8.4 in cPanel as well as in GitHub Actions.

## Product scope

The product combines a public landing page and an authenticated personal finance workspace. Core planned areas include income and expense records, category budgets, savings goals, spending summaries, financial education content, and a chatbot that gives general educational guidance. The user-supplied design references and design tokens are in [`UI/`](UI/).

External AI providers, bank synchronization, payments, credit scoring, and investment advice are not part of the initial implementation. Landing-page copy should distinguish planned capabilities from features that are already available.
