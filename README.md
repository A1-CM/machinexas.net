# Machinexas

Machinexas is a Laravel 13 application for financial education and manually recorded household budgeting. It helps users organize income, expenses, monthly category budgets, and savings goals, then review summaries based on the information they entered. It does not connect to banks, move money, assess credit, or provide regulated financial advice.

## Local setup

Requirements: PHP 8.4+, Composer, Node.js 22+, and npm.

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

SQLite is the default for local development. Set `APP_URL` and the database and mail values for your environment in `.env`. Choose the account currency in Preferences before adding records; Machinexas does not convert currencies, and the currency is locked after amounts or plans exist.

## Product areas

- Public product page with FAQs and proposed plan concepts. Paid subscriptions are not enabled.
- Private accounts with sign-in, registration, logout, password reset, and password change.
- Manually recorded income, expenses, and savings contributions, with summaries for a selected month.
- Monthly category limits with progress notices as recorded spending approaches or reaches a limit.
- Savings goals with contribution history, educational lessons, and account activity.
- A saved learning chat that uses a small set of built-in explanations. It does not call an external AI provider and does not give personalized financial advice.
- Role-protected lesson administration. After registering an account, a server administrator can grant lesson-editor access with `php artisan machinexas:promote-admin account@example.com`.

The supplied screen references and design tokens are in [`UI/`](UI/).

## Deployment

Pushing to `main` deploys through the A1-CM cPanel toolkit. A manual workflow dispatch supports choosing the cPanel document root. The separate rollback workflow restores one of the retained releases. Both workflows target the GitHub `production` environment, run with PHP 8.4 and Node 22, and use the pinned toolkit revision `3af62f41e91306196a5117a1071f12c66c5e97c5`.

Configure these GitHub production environment values before a live deployment:

- Variables: `CPANEL_HOST`, `CPANEL_USERNAME`, `CPANEL_HOME`, `CPANEL_DOMAIN`, `CPANEL_DB_NAME`, `CPANEL_DB_USER`, `DB_HOST`, `DB_PORT`, `MAIL_PORT`, `MAIL_SCHEME`.
- Secrets: `CPANEL_API_TOKEN`, `MAIL_HOST`, `APP_ENV_EXTRA`; add `TOOLKIT_READ_TOKEN` if the repository's default token cannot read `A1-CM/.github`.

The deployment workflow sets `APP_URL=https://machinexas.net`, `PROJECT_SLUG=machinexas`, and `CPANEL_HEALTH_PATH=/up`. Configure the production PHP handler as PHP 8.4 in cPanel as well as in GitHub Actions. No production deployment or push has been performed as part of the local implementation.
