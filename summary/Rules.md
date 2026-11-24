# Development Rules

## NADAI Notice Generation System

These rules apply to the developer and any AI coding assistant contributing to this project.

---

## 1. Product and Scope Rules

1. Build only what is supported by the approved PRD.
2. Keep the one-month MVP as the priority.
3. One fund transaction represents one LGU notice.
4. Each LGU transaction has its own fund, recipient, bank/branch, project, document, and QR information as applicable.
5. One transaction may contain multiple project rows.
6. The main consolidated output is one PDF containing selected generated notices.
7. Every individual notice must have its own QR code printed on it.
8. Do not assume that fields shared by two sample notices are globally shared across all transactions.
9. Do not add unconfirmed features as if they were approved requirements.
10. Ask for clarification when a business rule affects official document accuracy or data integrity.

---

## 2. Source-of-Truth Rules

Use this order when deciding what the application should do:

1. Explicitly confirmed requirements from the project owner and responsible office personnel.
2. The current approved NADAI notice template and official office procedures.
3. The PRD and Architecture documents after they are reviewed and approved.
4. Existing implementation conventions in the repository.
5. Developer/AI recommendations, clearly identified as proposals.

If sources conflict, do not silently choose one. Record the conflict and ask for confirmation.

Do not invent official fields, document-number formats, approval rules, fund rules, or legal wording.

---

## 3. AI Coding Assistant Rules

When using an AI coding assistant:

- Read `PRD.md`, `Architecture.md`, `Rules.md`, `Phases.md`, `Design.md`, and the latest `Memory.md` before making substantial changes.
- Inspect the existing repository before editing files.
- Follow the framework and package versions already installed unless a change is justified.
- Explain the intended files and approach before broad or destructive changes.
- Work in small, verifiable tasks.
- Do not rewrite unrelated code.
- Do not replace working project conventions with personal preferences.
- Do not create duplicate components, services, models, or utilities without checking whether one already exists.
- Do not claim that code was tested unless the relevant test or command was actually run.
- Report commands run, results, known failures, and remaining work.
- Do not hide errors by removing validation or suppressing exceptions.
- Never fabricate successful output, test results, or deployment status.

---

## 4. Code Quality Rules

- Follow Laravel conventions for routes, controllers, requests, models, migrations, and services.
- Keep controllers focused; place document-generation and PDF-merging workflows in dedicated services.
- Use Form Request validation for substantial input forms.
- Use Eloquent relationships rather than hand-built relationship logic where practical.
- Use database transactions when saving a transaction with multiple project rows.
- Keep React components focused and reusable.
- Use the established Inertia patterns in the project.
- Keep business rules out of presentation components.
- Use clear, consistent naming.
- Avoid unnecessary abstractions and premature optimization.
- Add comments for non-obvious business logic, not for every line.

---

## 5. Data and Financial Rules

- Store money using fixed-precision decimal database types.
- Do not use binary floating-point arithmetic for authoritative monetary calculations.
- Do not guess rounding or decimal rules.
- Do not guess the amount-in-words format.
- Calculate project totals from the saved project rows.
- Compare project totals with the transaction amount according to the office-approved rule.
- Keep each project's amount attached to the correct transaction.
- Prevent one LGU transaction from accidentally modifying another.
- Enforce document-number uniqueness only according to the confirmed numbering policy.
- Preserve generated-document history when regeneration/versioning is required.

---

## 6. Document and QR Rules

- Use the approved NADAI template as the source of layout truth.
- Do not casually change official wording, logos, signatures, footers, margins, or page setup.
- Test document output with both short and long values.
- Test one-project and multiple-project notices.
- Confirm amount in figures and words against the source transaction.
- Every generated notice must include its own QR code.
- QR codes must not contain full sensitive financial or personal information.
- Do not assume a QR verification website exists.
- Verify the PDF file before recording generation as successful.
- Do not merge missing, invalid, or incomplete PDFs.
- Do not silently overwrite an issued document.

---

## 7. Security and Privacy Rules

- Require authentication for protected pages.
- Authorize access to individual transactions and generated files.
- Validate all user input on the server.
- Use framework security protections, including CSRF protection.
- Never commit passwords, API keys, tokens, or production credentials.
- Do not put real government records into public repositories, public AI prompts, or unapproved third-party services.
- Use approved sample/test data during development.
- Store generated documents in controlled storage.
- Do not expose internal file paths or predictable public download links.
- Follow office instructions for backups, retention, and access.

---

## 8. Dependency and Environment Rules

- Check package compatibility with the installed PHP, Laravel, and Node versions before adding dependencies.
- Prefer maintained packages.
- Do not install a package solely because an AI suggested it; verify its purpose and compatibility.
- Confirm LibreOffice availability and execution permissions on the target environment.
- Document system-level dependencies needed for deployment.
- Do not make destructive environment changes without explaining the impact and obtaining approval.
- Keep local development configuration separate from production secrets.

---

## 9. Git and Change Management

- Make small, meaningful commits.
- Do not commit `.env`, credentials, generated sensitive files, or local machine-specific artifacts.
- Review `git diff` before committing.
- Do not force-push or rewrite shared history unless explicitly authorized.
- Keep migrations consistent with the approved data model.
- Do not edit an already-applied migration as a substitute for creating a new migration in a shared environment.

---

## 10. Definition of a Completed Task

A task is complete only when:

1. The requested behavior is implemented.
2. Validation and authorization are considered.
3. Relevant tests or manual verification are performed.
4. No unrelated functionality is broken to the best of the available checks.
5. The developer records what changed and any remaining limitations in `Memory.md`.

If a task cannot be completed, state what is blocked and what information or action is needed.
