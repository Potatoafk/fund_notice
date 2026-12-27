# Fund Notice / NADAI Notice Generation System

A Laravel + React/Inertia application for the Bureau of the Treasury Regional Office VIII fund-notice workflow. The system records receiving transactions, divides eligible fund releases among provinces, municipalities, or barangays, maintains project breakdowns and bank/branch details, produces NADAI draft PDFs, and exports transaction/project reports to Excel.

The implementation in this repository is an internal administrative system. It is not a public QR-verification service and is not a replacement for office-approved notice procedures until the remaining template fields and document rules are confirmed.

## Project status

The core fund transaction, allocation, reporting, and draft-notice workflows are implemented and covered by a focused Pest test suite. The following should be treated as draft or partial functionality:

- Generated NADAI notices are a **draft PDF rendered from a Blade template**. It does not yet load an approved DOCX template or store generated PDF files.
- The notice template contains placeholders for ADA/value date, purpose, QR code, and signatory information.
- QR codes are not yet generated or printed.
- The NADAI page lists saved place allocations; direct releases (`NTA`, `PGF`, and `SSNT`) are not currently listed for notice printing.
- Admin routes for fund numbers, releases/types, locations, and banks render clear placeholders; there is no full CRUD UI for those directories.
- The planning documents are broader than the implemented system. Refer to [summary/PRD.md](summary/PRD.md), [summary/Architecture.md](summary/Architecture.md), [summary/Design.md](summary/Design.md), [summary/Phases.md](summary/Phases.md), and [summary/Rules.md](summary/Rules.md) for the original requirements and open decisions.

## Core features

### Authentication and account separation

- Separate regular-user and administrator login sessions.
- Regular accounts use the `web` guard and Fortify authentication features.
- Administrators use a separate `admin` guard and `Admin` model.
- The shared `/dashboard` route sends administrators to the admin dashboard and regular users to the regular-user dashboard.
- Fortify provides registration, password reset, profile settings, password update, passkey support, and optional two-factor authentication.
- Email verification exists in the framework but is not required by the current login/registration flow.

### Administrator features

- View and paginate regular user accounts.
- Create regular users with validated passwords.
- Edit names and email addresses.
- Reset a user's password through the administrator user-management form.
- Delete regular user accounts.
- Access admin dashboard placeholder pages for future fund-number, release, location, and bank administration.

### Fund transaction management

- Choose a release category: `LGSF`, `PGF`, `SSNT`, or `NTA`.
- Choose an LGSF release type when applicable: `FA`, `GGGP`, `SAFPB`, `FCF`, `GEF`, `SBDB`, or `NDRRF`.
- Record batch number, fund number, SARO number/date, NCA number/date, bank, total amount, and transaction date.
- Automatically create a previously unknown fund number while saving a transaction.
- Show transactions in a filterable, searchable table.
- Filter by text, release, status, or bank.
- View transaction details and any allocation rows.
- Delete transactions that do not have allocations.
- Keep direct releases without place-based allocation and prohibit fund allocations for `NTA`, `PGF`, and `SSNT`.

### Place and project allocation

- Allocate an eligible receiving transaction to province, municipality, or barangay levels.
- Validate that selected municipalities belong to selected provinces.
- Validate that selected barangays belong to selected municipalities.
- Restrict branches to the bank recorded on the transaction.
- Add multiple allocated places in a single allocation batch.
- Add multiple named project rows and amounts beneath each place.
- Use exact integer-cent calculations for financial totals.
- Reject project totals that exceed their place amount.
- Reject place totals that exceed the remaining transaction amount.
- Track existing allocations and update status to `Pending`, `Partially Allocated`, or `Allocated` as appropriate.
- Preserve an existing `Processed` status instead of overwriting it.
- Prevent deletion of a transaction once fund allocations exist.

### Location and bank directories

- Regional location hierarchy for Region VIII: province, municipality, and barangay.
- Seeded provinces: Biliran, Eastern Samar, Leyte, Northern Samar, Southern Leyte, and Samar.
- Seeded municipalities for the Region VIII provinces.
- Seeded allocation levels: province, municipality, and barangay.
- Seeded banks: `LBP`, `DBP`, and `PVB`, with bank branches.
- Province, municipality, and barangay records can store both legacy and structured official-name fields.
- Location data can include a governor, mayor, or barangay chairman name and a default bank branch.
- The location-directory CSV in `database/seeders/location-directory.csv` imports official names and branch associations, with duplicate and consistency checks.

### NADAI draft printing

- List saved place allocations in paginated NADAI draft results.
- Select one or more allocations and generate a combined PDF preview for printing.
- Generate each selected place as a separate notice section.
- Reject notices longer than two pages.
- Validate that the combined PDF can keep each selected notice on its own page sequence.
- Format monetary values exactly in pesos and centavos.
- Format amounts in words, including singular and plural peso/centavo forms.
- Render the official-style letterhead, footer, notice details, project table, and fixed-page footer.
- Stream the result as `nadai-draft.pdf` for browser preview or printing.

The current Blade template visibly marks or labels some values as `Not provided`. It does not have an actual QR image, and the following values must be supplied or confirmed before office production use: ADA number/value date, purpose, QR code content, final signatory, and exact approved notice wording/layout.

### Reports and Excel export

- Present a summary report page for every receiving transaction.
- Treat direct releases (`NTA`, `PGF`, `SSNT`) as fully allocated for report totals.
- Display transaction details and project breakdown on a report page.
- Export up to 1,000 selected transaction IDs into an `.xlsx` workbook.
- Export a **Summary** sheet with transaction totals and place/project counts.
- Export a **Projects** sheet with province, municipality, barangay, branch, place amount, project name, and project amount.
- Include exact total rows for allocated/place amounts and project amounts.
- Use `Maatwebsite/Excel` and `PhpSpreadsheet` for workbook generation.

### User settings

- Edit profile name and email address.
- Delete the regular-user account after password confirmation.
- Confirm the password before accessing security settings.
- Update the password with Laravel password rules and throttling.
- Manage appearance preferences.
- Manage passkeys and two-factor authentication when enabled by the Fortify configuration.

## Technology stack

| Area | Technology |
| --- | --- |
| Runtime | PHP 8.5, PHP 8.4+ required by Composer metadata |
| Backend | Laravel 13 |
| Frontend | React 19, TypeScript 5.7 |
| SPA integration | Inertia.js 3 |
| Styling | Tailwind CSS 4, Radix UI primitives, Lucide icons |
| Build tooling | Vite Plus/Vite, Laravel Vite Plugin, Wayfinder |
| Local database | SQLite by default |
| Authentication | Laravel Fortify, Laravel passkeys, separate guards |
| PDF | DomPDF / `barryvdh/laravel-dompdf` |
| Excel | Maatwebsite Excel / `PhpSpreadsheet` |
| Validation/tests | Laravel validation, Pest 5, PHPUnit integration |
| Static analysis/style | Larastan/PHPStan and Laravel Pint |

PHP extensions required or used by the installed dependency set include `intl`, `gd`, and `zip`.

## Application architecture

This is a single Laravel application using Inertia rather than a separate REST API.

```text
Browser
  |
  | HTTP / Inertia visits and responses
  v
Laravel routes
  |
  +-- Controllers / Form Requests / middleware
  |
  +-- Eloquent models and database
  |
  +-- Blade PDF view or Excel export
  |
  v
React/Inertia pages
```

Laravel owns routing, authentication, validation, sessions, database access, PDF rendering, and Excel export. React provides pages and interactive components. The application does not maintain a second state-management server or REST backend.

## Repository structure

```text
app/
├── Actions/Fortify/             Fortify registration/password actions
├── Concerns/                    Shared official-name behavior
├── Exports/                     Excel report and sheet classes
├── Http/
│   ├── Controllers/             Inertia, authentication, report, and print controllers
│   ├── Middleware/              Appearance and Inertia shared state
│   └── Requests/                Server-side transaction/allocation validation
├── Models/                      Eloquent domain and account models
├── Providers/                   Fortify and application providers
└── Support/                     Exact cent-based money utilities

database/
├── factories/                   Pest/factory test data
├── migrations/                  Current schema evolution
├── seeders/                     Accounts, releases, locations, banks, and fund numbers
└── seeders/location-directory.csv

resources/
├── js/components/               Shared and Radix UI components
├── js/layouts/                  App and authentication layouts
├── js/lib/                      Client-side filtering, amount, report utilities
├── js/pages/                    Inertia React pages
└── views/nadai/                 A4 NADAI Blade PDF template and seal assets

routes/
├── web.php                      Application, transaction, report, NADAI, and admin routes
├── settings.php                 Profile, password, appearance, and passkey routes
└── console.php                  Scheduled/console routes

summary/                         PRD and implementation planning documents
tests/                          Pest feature and unit tests
config/                         Laravel configuration
public/                         Public assets and entry point
storage/                       Logs, framework cache, and local files
```

## Route and guard overview

Public routes include the welcome page and regular-user/admin login pages.

### Regular-user routes (`auth:web`)

- `/dashboard`, `/user/dashboard` — pending transaction dashboard.
- `/releases/lgsf/types` — choose an LGSF type or direct release form.
- `/receiving-transactions` — transaction list and creation details.
- `/receiving-transactions/{id}/allocation` — place/project allocation form.
- `/allocated-releases` — allocated transaction summary.
- `/nadai` — saved-place notice draft selection and PDF generation.
- `/reports` — report summary and Excel export.
- `/settings/*` — profile, security, and appearance settings.

### Administrator routes (`auth:admin`)

- `/admin/dashboard` — administrator dashboard.
- `/admin/users` — user account management.
- `/admin/fund-numbers` — placeholder.
- `/admin/releases` — placeholder.
- `/admin/locations` — placeholder.
- `/admin/banks` — placeholder.

See `php artisan route:list --except-vendor` for the authoritative route list.

## Domain data model

```text
Admin
  Separate admin authentication table and session guard.

User
  Regular account.

FundNumber 1 -- many ReceivingTransaction
Release 1 -- many ReleaseType
Release 1 -- many ReceivingTransaction
ReleaseType 1 -- many ReceivingTransaction
Bank 1 -- many ReceivingTransaction
Bank 1 -- many BankBranch
BankBranch 1 -- many AllottedPlace

ReceivingTransaction 1 -- many FundAllocation
FundAllocation 1 -- many AllottedPlace
AllottedPlace 1 -- many AllocationProject

Province 1 -- many Municipality
Municipality 1 -- many Barangay
Province/Municipality/Barangay -- optional BankBranch
```

### Main domain tables

- `receiving_transactions` — transaction header: batch, fund, release, release type, bank, SARO/NCA, amount, date, status.
- `fund_numbers` — reusable fund-number directory.
- `releases` — `LGSF`, `NTA`, `PGF`, `SSNT`, and so on.
- `release_types` — LGSF subtypes.
- `fund_allocation` — allocation batches linked to eligible transactions and banks.
- `allotted_places` — province, municipality, or barangay allocation detail with amount and branch.
- `allocation_projects` — named project rows belonging to an allotted place.
- `provinces`, `municipalities`, `barangays` — location hierarchy and officials.
- `banks`, `bank_branches` — banking directory.
- `allocation_levels` — province/municipality/barangay levels.

Money is stored in fixed-precision decimal columns. `App\Support\Amount` performs authoritative calculations in integer cents instead of binary floating-point arithmetic.

## Main workflows

### Create a receiving transaction

1. Open `/dashboard` or `/receiving-transactions` as an authenticated regular user.
2. Choose `New Transaction`.
3. Choose a release category.
4. For LGSF, choose a release type.
5. Enter fund number, bank, amount, transaction date, SARO, SARO date, NCA, and NCA date.
6. Save.
7. The transaction is initially marked `Pending`.
8. Direct releases (`NTA`, `PGF`, `SSNT`) stop at the transaction stage.

### Allocate an LGSF-style transaction

1. Open the receiving transaction details.
2. Choose `Allocate` when the release requires place allocation.
3. Add one or more province, municipality, or barangay places.
4. Choose a branch belonging to the transaction bank.
5. Enter the place amount and one or more project rows.
6. Save the allocation.
7. Status becomes `Allocated` when the remaining amount is zero or `Partially Allocated` when not fully allocated.

### Print NADAI drafts

1. Open `/nadai`.
2. Review saved place allocations.
3. Select one or more rows.
4. Generate the PDF preview.
5. Review the notice page count and data.
6. Print or save the browser-opened PDF.

A current notice may span one or two pages. The application rejects a selected notice if it exceeds two pages.

### Export reports

1. Open `/reports`.
2. Review the summary table.
3. Select transaction IDs in the report UI.
4. Export a two-sheet Excel workbook.

The export validates IDs, limits the request to 1,000 IDs, and returns `404` when no valid transactions are found.

## Setup

### Prerequisites

- PHP 8.4 or newer
- PHP extensions: `intl`, `gd`, `zip`
- Composer
- Node.js and npm (Node 20+ is a practical baseline)
- SQLite support for the default local configuration
- A writable `storage/` directory

### Fast setup

The Composer setup script creates `.env`, generates the app key, migrates the default SQLite database, installs npm dependencies, and builds assets:

```bash
composer setup
```

Run the application during development:

```bash
composer run dev
```

The equivalent foreground server setup is:

```bash
cp -n .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
php artisan serve
```

Open `http://localhost:8000` unless `APP_URL` or your server configuration specifies another address.

### Database configuration

The default `.env.example` uses SQLite. Ensure the SQLite database file exists if it was not created by setup:

```bash
mkdir -p database
touch database/database.sqlite
php artisan migrate --seed
```

For MySQL or PostgreSQL, update `DB_*` values in `.env`, create the database, and run migrations. The target production database engine should be confirmed before deployment because the project planning documents and local configuration specifically use SQLite only as the development baseline.

## Seeded local accounts

```text
Administrator:
  email: admin@example.com
  password: password

Regular user:
  email: user@example.com
  password: password
```

These accounts are for local development only. Change or remove them before deployment.

## Database and seed workflow

Run all migrations and seeders:

```bash
php artisan migrate --seed
```

Refresh a local development database:

```bash
php artisan migrate:fresh --seed
```

Run a location directory-only seeding operation:

```bash
php artisan db:seed --class=LocationDirectorySeeder
```

The main seeder creates accounts, fund numbers, releases/types, allocation levels, Region VIII locations, banks/branches, and the location directory associations.

## Development commands

```bash
composer run dev       # Start Laravel development processes
npm run dev            # Vite development server
npm run build          # Production frontend build
npm run check          # Vite Plus checks
npm run types:check    # TypeScript type check
composer run lint      # Laravel Pint formatting
composer run lint:check
composer run ci:check  # Frontend checks, PHPStan, and tests
php artisan route:list --except-vendor
php artisan migrate --seed
```

## Testing

Pest feature tests cover authentication, account management, dashboards, receiving transactions, allocations, statuses, locations, official names, banks, fund numbers, releases, reports, Excel exports, and NADAI PDFs.

Run the full suite:

```bash
php artisan test --compact
```

Or run a targeted file:

```bash
php artisan test --compact tests/Feature/NadaiTest.php
```

As of the latest validation run in this repository:

- 158 tests were discovered.
- 148 passed.
- 1 failed.
- 9 were skipped.
- The failure is the release-seeder test at `tests/Feature/ReleaseTablesTest.php:38`.
- The test expects `PCMB` among seeded releases, while the current `ReleaseSeeder` seeds only `LGSF`, `PGF`, `SSNT`, and `NTA`.

This README records the current test state rather than changing or concealing the mismatch.

## Data precision and validation rules

- Monetary amounts use decimal columns and exact integer-cent calculations.
- Allocation place amounts must be positive.
- Place/project amounts support up to two decimal places and the configured maximum.
- Project amounts must not exceed the allotted place amount.
- Multiple place allocations cannot exceed the receiving transaction total.
- Existing allocation totals are checked with database row locking.
- A branch must belong to the transaction bank.
- A municipality must belong to the selected province.
- A barangay must belong to the selected municipality.
- Transactions with allocations cannot be deleted.
- Direct releases cannot use place-based allocations.

## Security and authorization

- Protected user pages use `auth:web`.
- Protected administrator pages use `auth:admin`.
- CSRF protection applies to state-changing web routes.
- Passwords are hashed and password reset tokens are not stored as a plain credential.
- The regular-user and admin providers are intentionally separated.
- Record mutations use server-side Form Request or controller validation.
- Allocation creation is performed in a database transaction for place/project consistency.
- Generated NADAI content is streamed rather than exposed as a predictable public file URL.
- Sensitive government records, credentials, and real notice data must not be committed to source control.

## Production deployment considerations

Before production use, confirm and document:

1. Approved PHP, database, web server, and filesystem configuration.
2. Production database engine and migration/backup strategy.
3. Secure production credentials and removal of seeded development accounts.
4. Official NADAI DOCX or final Blade layout and every required field.
5. ADA/value date, purpose, signatory, contact, and QR-data rules.
6. QR code generation and an allowed verification destination.
7. PDF storage and retention policy.
8. Direct-release notice behavior.
9. Document-number and regeneration/versioning rules.
10. Office approval rules and audit-log requirements.
11. Excel export columns and document retention requirements.
12. Whether DomPDF remains acceptable for the final notice template or whether an approved conversion tool is required.

## Known limitations

- No official generated-document storage or retrieval model exists.
- No actual QR code library or QR payload workflow is implemented.
- No audit-log model records transaction, PDF, or export history.
- No transaction update route exists; the implemented receiving transaction UI is focused on create, view, list, allocation, and delete operations.
- No full directory-management CRUD UI exists behind the admin placeholder pages.
- The PDF template includes placeholder official text and values that must not be treated as approved output.
- Direct releases are not included in the NADAI allocation/printing list.
- The release seeder and a release-table test disagree on whether `PCMB` is part of the configured releases.
- The source planning documents call the system an MVP under active requirements confirmation; unresolved legal/office rules remain intentionally blocked rather than guessed.

## License

No project-specific license is currently declared in this README or repository metadata. `composer.json` and the starter package identify MIT as the Composer license, but that should not be treated as a final project ownership/license decision until the repository owner confirms one.
