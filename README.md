# Fund Notice

Fund Notice is a Laravel 13 and React/Inertia application for the Bureau of the Treasury Regional Office VIII fund-notice workflow. It supports receiving-fund transactions, place and project allocations, NADAI draft previews, and Excel reports.

## Summary

- Separate regular-user and administrator authentication.
- Record receiving transactions for `LGSF`, `PGF`, `SSNT`, and `NTA` releases.
- Allocate eligible `LGSF` transactions to provinces, municipalities, or barangays.
- Break allocations down by project and bank branch.
- Generate draft NADAI PDFs for selected place allocations.
- View transaction reports and export selected records to Excel.
- Maintain an initial Region VIII location and banking dataset through seeders.

## Technology

- PHP 8.4+ and Laravel 13
- React 19, TypeScript, and Inertia.js 3
- Tailwind CSS 4 and Vite Plus
- SQLite for local development
- DomPDF for NADAI drafts
- Maatwebsite Excel for report exports
- Pest for tests

## Requirements

Install the following before running the project:

- PHP 8.4 or newer
- PHP extensions: `intl`, `gd`, and `zip`
- Composer
- Node.js 20 or newer
- npm
- SQLite with PHP support

## Run locally

### 1. Clone and enter the project

```bash
git clone <repository-url>
cd fund_notice
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Create the environment file

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Create the SQLite database

```bash
touch database/database.sqlite
```

The default `.env.example` is configured for SQLite:

```env
DB_CONNECTION=sqlite
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

### 5. Migrate and seed

```bash
php artisan migrate --seed
```

To rebuild a local database from scratch:

```bash
php artisan migrate:fresh --seed
```

### 6. Start the application

Run Laravel and Vite together:

```bash
composer run dev
```

The site will be available at:

```text
http://localhost:8000
```

You can also start Laravel and Vite separately:

```bash
php artisan serve
npm run dev
```

## Development accounts

Local seeders create these accounts:

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@example.com` | `password` |
| Regular user | `user@example.com` | `password` |

Use `/admin/login` for administrator access. These accounts are for local development only; remove or change them before deployment.

## Main features

- User dashboard: `/dashboard`
- Receiving transactions: `/receiving-transactions`
- Allocated releases: `/allocated-releases`
- NADAI draft printing: `/nadai`
- Reports: `/reports`
- Profile and security settings: `/settings/profile`
- Administrator dashboard: `/admin/dashboard`
- Administrator users: `/admin/users`

## Common commands

```bash
php artisan migrate --seed        # Apply migrations and seed data
php artisan migrate:fresh --seed  # Rebuild and seed the local database
php artisan route:list            # Inspect application routes
composer run dev                  # Run the development stack
npm run dev                       # Run Vite only
npm run build                     # Build frontend assets for production
php artisan test --compact        # Run the Pest test suite
```

## Testing

Run the full test suite:

```bash
php artisan test --compact
```

Run one test file:

```bash
php artisan test --compact tests/Feature/NadaiTest.php
```

Before deployment, also run:

```bash
npm run check
npm run types:check
php artisan route:list --except-vendor
```

## Production notes

- Use an approved database configuration and apply migrations to it with `php artisan migrate --force`.
- Replace seeded accounts and credentials before deployment.
- Use a production queue/cache/session configuration instead of the local SQLite-backed defaults.
- Confirm the final NADAI template, ADA details, purpose, signatory, and QR requirements before production use.
- Review storage permissions and PDF/report retention requirements.
- The current NADAI PDF is a draft Blade view and may contain placeholder values.

## Known limitations

- Administrative fund, release, location, and bank sections are placeholders rather than complete CRUD interfaces.
- NADAI PDFs do not include approved ADA, purpose, QR, or signatory data unless supplied separately.
- Direct releases are tracked as transactions but are not included in the place-allocation and NADAI print workflow.
- Generated NADAI PDFs are streamed to the browser and are not stored by the application.
- The project does not yet maintain audit history for transactions or generated documents.

## License

No project-specific license has been declared. The Composer package metadata references MIT, but repository ownership and a final license should be confirmed before public distribution.
