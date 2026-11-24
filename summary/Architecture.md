# Application Architecture

## NADAI Notice Generation System

**Status:** Current implementation baseline with planned MVP extensions  
**Planning date:** 11 November 2026  
**Target:** One-month MVP

---

## 1. Architecture Decision

The application is a single Laravel web application using React with
Inertia.js. It does not use a separate React application or REST API.

Laravel owns routing, authentication, authorization, validation, database
access, session handling, and future document-generation workflows. React
provides the pages, forms, dashboards, and interactive components through
Inertia.

The current implementation establishes the authentication and dashboard
foundation. Transaction management, notice generation, QR generation, PDF
merging, and Excel export remain planned MVP work.

---

## 2. Current Technology Stack

| Layer                | Technology                                     | Current responsibility                                                                     |
| -------------------- | ---------------------------------------------- | ------------------------------------------------------------------------------------------ |
| Backend              | Laravel 13                                     | Routes, controllers, validation, authentication, sessions                                  |
| Runtime              | PHP 8.5                                        | Laravel application runtime                                                                |
| Frontend             | React 19 + Inertia.js 3                        | Pages, forms, dashboards, navigation                                                       |
| Styling              | Tailwind CSS 4 + shadcn/ui-style components    | Styling and reusable UI primitives                                                         |
| Build tooling        | Vite Plus/Vite, Laravel Vite plugin, Wayfinder | Asset builds and typed route helpers                                                       |
| Database             | SQLite locally                                 | Authentication, sessions, cache, jobs, and current application data                        |
| Authentication       | Laravel Fortify                                | Regular user login, registration, password reset, and configured account security features |
| Admin authentication | Laravel session guard                          | Separate Admin model, provider, guard, login, and logout                                   |
| File storage         | Laravel filesystem abstraction                 | Planned controlled storage for generated documents                                         |

The target deployment database is not yet confirmed. The current local
configuration uses SQLite. Do not document MySQL as the active database until
the deployment environment is confirmed.

System-level document dependencies such as LibreOffice, PHPWord, a PDF merge
library, QR-code library, and Excel package are planned but are not yet part of
the implemented application workflow.

---

## 3. Implemented Authentication Architecture

The application has two separate account types and database tables.

### Admin accounts

- Model: `App\Models\Admin`
- Table: `admins`
- Guard: `admin`
- Provider: `admins`
- Login page: `/admin/login`
- Dashboard: `/admin/dashboard`
- Login/logout controller: `App\Http\Controllers\Admin\AuthController`

Admins can create regular user accounts through the Admin dashboard.

### Regular user accounts

- Model: `App\Models\User`
- Table: `users`
- Guard: `web`
- Provider: `users`
- Login page: `/login`
- Dashboard: `/user/dashboard`
- Authentication flow: Laravel Fortify

Regular users can register through the existing registration page. Admins can
also create regular users from the Admin dashboard.

### Authentication boundaries

- Admin routes use `auth:admin`.
- Regular user routes and settings use `auth:web`.
- Unauthenticated Admin paths redirect to `/admin/login`.
- Unauthenticated regular-user paths redirect to `/login`.
- The `role` column and role-based account logic are not used.
- Email verification is disabled. Login and registration do not require email
  delivery or a verified email address.
- Passwords are hashed by Laravel and are never stored as plain text.

The `email_verified_at` column remains in the existing `users` table because it
was created by the original Laravel schema, but it is not used as a
requirement by the current authentication flow.

---

## 4. Current Application Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── AuthController.php
│   │   │   └── UserController.php
│   │   └── Settings/
│   └── Middleware/
│       └── HandleInertiaRequests.php
├── Models/
│   ├── Admin.php
│   └── User.php
└── Providers/
    └── FortifyServiceProvider.php

resources/js/
├── components/
├── layouts/
├── pages/
│   ├── admin/
│   │   └── dashboard.tsx
│   ├── auth/
│   │   ├── admin/login.tsx
│   │   └── login.tsx
│   ├── settings/
│   └── user/
│       └── dashboard.tsx
└── routes/
    └── generated by Wayfinder

database/
├── factories/
├── migrations/
└── seeders/

routes/
├── web.php
└── settings.php
```

The Admin dashboard currently displays user accounts and provides a form for
creating regular users. The regular-user dashboard is a separate page and does
not share the Admin dashboard's authorization boundary.

---

## 5. Current Database Model

### `admins`

Stores administrator login accounts.

Current account fields:

- `id`
- `name`
- `email`
- `password`
- `remember_token`
- timestamps

### `users`

Stores regular user login accounts.

Current account fields include:

- `id`
- `name`
- `email`
- `password`
- `remember_token`
- existing Laravel security fields
- timestamps

The `users` table no longer uses a role field. The `admins` and `users` tables
are intentionally separate.

### Current supporting tables

The Laravel application also contains the framework tables for sessions,
cache, jobs, password-reset tokens, and passkeys/two-factor authentication
support as configured by the installed starter features.

### Planned domain tables

These tables are not implemented yet and must be designed only after the
official template and office rules are confirmed:

- `fund_transactions`
- `projects`
- `banks` or another approved bank/branch lookup structure
- `generated_documents`
- `audit_logs`

---

## 6. Planned Domain Relationships

The planned MVP data model is:

```text
User 1 -------- many FundTransactions
User 1 -------- many GeneratedDocuments (generated_by)

FundTransaction 1 -------- many Projects
FundTransaction 1 -------- many GeneratedDocuments

Bank/Branch 1 -------- many FundTransactions (if approved)
```

One fund transaction represents one LGU notice. A transaction may contain
multiple projects, but unrelated LGUs must not be grouped into one transaction.

Exact columns, required fields, status values, document-number rules, and
financial validation rules remain unconfirmed.

---

## 7. Planned Laravel Extension Structure

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── FundTransactionController.php
│   │   ├── NoticeController.php
│   │   └── ExportController.php
│   └── Requests/
│       ├── StoreFundTransactionRequest.php
│       └── UpdateFundTransactionRequest.php
├── Models/
│   ├── FundTransaction.php
│   ├── Project.php
│   ├── Bank.php
│   ├── GeneratedDocument.php
│   └── AuditLog.php
└── Services/
    ├── NoticeGenerationService.php
    ├── QrCodeService.php
    ├── PdfConversionService.php
    └── PdfMergeService.php
```

Controllers should remain focused on HTTP concerns. Document generation,
conversion, QR creation, PDF merging, and export behavior belong in dedicated
services.

---

## 8. Planned Document Generation Pipeline

The document workflow is not implemented yet. Once the official NADAI template
and office rules are available, the planned pipeline is:

1. Load one transaction and its project rows.
2. Validate required fields and office-approved amount rules.
3. Generate a unique QR reference.
4. Create the QR image without embedding sensitive information.
5. Populate the approved DOCX template.
6. Convert the DOCX to PDF using LibreOffice headless or an approved alternative.
7. Verify that the PDF exists and is readable.
8. Store the generated file and metadata in controlled storage.
9. Return the notice for authorized review or download.

The actual template must be tested with short and long values, one and
multiple project rows, page breaks, headers, footers, signatures, and amount
formatting before this workflow is considered complete.

---

## 9. Planned Combined PDF Workflow

The combined PDF feature is not implemented yet. It should:

1. Receive selected generated-document IDs.
2. Authorize the current user for every selected document.
3. Verify that every source PDF exists and is readable.
4. Merge valid PDFs in the required order.
5. Store the combined output temporarily or according to approved retention rules.
6. Provide the combined PDF through an authorized download response.

Missing, invalid, incomplete, or unauthorized PDFs must be rejected clearly.
The original individual notices and their QR codes must remain unchanged.

---

## 10. Storage and Security Rules

- Use Laravel's storage abstraction for generated files.
- Store generated documents in controlled, non-public storage by default.
- Do not expose server filesystem paths or predictable unauthenticated URLs.
- Authenticate protected pages and authorize individual records and files.
- Use server-side validation for all user input.
- Use database transactions when saving a transaction and its project rows.
- Store money using fixed-precision decimal columns.
- Do not silently overwrite an issued document.
- Define regeneration/versioning behavior before implementing it.
- Keep QR content free of full financial or personal details.
- Never commit passwords, tokens, API keys, or production credentials.

---

## 11. Current Seeded Development Accounts

The development seeder creates:

```text
Admin:
email: admin@example.com
password: password

User:
email: user@example.com
password: password
```

These credentials are for local development only and must be changed or
removed before production deployment.

---

## 12. Architecture Decisions Still Requiring Confirmation

The following decisions are not settled by the current implementation:

1. Production database engine and deployment environment.
2. Exact required fields for each LGSF type.
3. Official fund-number and document-number formats.
4. Amount rounding, decimal, amount-in-words, and project-total rules.
5. Whether project-total mismatches block saving or only produce warnings.
6. Whether source Central Office documents must be uploaded.
7. Whether bank arrangement papers are in scope.
8. QR verification destination and permitted displayed information.
9. Excel export columns and layout.
10. Backup, retention, and access-control requirements.
11. Availability and permissions for LibreOffice on the target server.

Do not implement these as assumptions. Resolve them against the approved
template and office procedures first.
