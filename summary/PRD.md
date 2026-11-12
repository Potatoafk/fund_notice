# Product Requirements Document (PRD)

## NADAI Notice Generation System

**Organization:** Bureau of the Treasury – Regional Office VIII  
**Document status:** Draft for requirements confirmation  
**Planning date:** 11 November 2026  
**Target MVP development period:** One month

---

## 1. Product Summary

The NADAI Notice Generation System is a web-based internal application intended to digitize the encoding, management, retrieval, and generation of NADAI notices for fund transactions involving Local Government Units (LGUs).

The current workflow involves receiving fund information from the Central Office, checking the information, preparing bank-related paperwork, encoding LGU and fund details in Excel, and using Microsoft Word Mail Merge with an existing notice template.

The proposed system will centralize transaction data and use it to generate notices in the approved format. Authorized employees will also be able to search and filter records, export transaction data to Excel, and combine selected generated notices into one PDF.

### Core rule

**One fund transaction represents one LGU notice.**

Each transaction is independent and contains its own LGU/recipient information, fund details, bank and branch information, project breakdown, document number, and generated QR code. One transaction can contain multiple projects.

---

## 2. Problem

The existing process depends on manual verification and repeated encoding across Excel and Word. This creates repetitive work and increases the possibility of inconsistent or incorrectly copied information.

The office needs a system that can:

- Keep each LGU fund transaction in a structured record.
- Store multiple projects and their individual amounts under one transaction.
- Generate a notice using the existing approved format.
- Print a QR code on each notice.
- Retrieve and filter transaction and notice records.
- Combine selected notices into one PDF.
- Export applicable transaction data to Excel.

---

## 3. Goals

### Primary goal

Develop a reliable internal system that reduces repetitive encoding and document preparation for NADAI notices.

### Specific goals

1. Provide authenticated access to authorized employees.
2. Create, view, and update independent LGU fund transactions.
3. Capture fund, LGU, recipient, bank, project, reference, contact, and signatory details required by the notice.
4. Support multiple project rows per transaction.
5. Validate required information and reconcile project totals using office-approved rules.
6. Generate a notice using the existing NADAI template.
7. Generate and print a QR code on every notice.
8. Store generated notice PDFs for later retrieval.
9. Combine selected generated notices into one downloadable PDF.
10. Search and filter transaction records.
11. Export filtered or selected records to Excel.
12. Maintain basic traceability of important actions.

---

## 4. Users

### Authorized employee

The primary user. Can access the transaction and notice-management features assigned by the office, encode transactions, generate notices, retrieve records, and export data.

### Administrator

Manages user accounts and system-level settings.

A separate validator/approver role is not yet confirmed. Do not implement a complex approval hierarchy until the office defines the actual workflow and permissions.

---

## 5. User Workflow

1. User signs in.
2. User opens the fund transaction list.
3. User creates a new transaction.
4. User enters fund information, including applicable LGSF type, fund number, amount, and financial references.
5. User enters LGU and recipient information.
6. User enters the bank and branch details for that LGU transaction.
7. User adds one or more projects and their individual amounts.
8. User enters document, date, contact-person, and signatory details required by the template.
9. User saves the transaction.
10. The system validates required information and applicable amount rules.
11. User generates the NADAI notice.
12. The system populates the approved template, inserts a QR code, and creates a PDF.
13. User reviews the generated notice.
14. User selects multiple generated notices and requests one combined PDF.
15. User can later search, filter, retrieve, or export transaction records.

---

## 6. Functional Requirements

### FR-01 Authentication

- Users must log in to access protected application pages.
- Users must be able to log out.
- Protected records and generated files must not be accessible to unauthenticated visitors.

### FR-02 Transaction management

- Users with appropriate permissions can create, view, and update fund transactions.
- Each transaction represents one LGU notice.
- Each transaction has a unique internal record identifier.
- Transactions are displayed in a searchable table.

### FR-03 Fund information

Capture applicable fields required by the approved notice, including:

- LGSF type, such as FA or NDRRF, where applicable.
- Fund number.
- Fund amount.
- Financial reference numbers and dates, such as SARO and NCA references where required.
- Other fund-related fields confirmed by the office.

### FR-04 LGU and recipient information

Capture applicable information such as:

- Province, municipality, or other LGU classification.
- LGU name.
- Recipient official's name and title.
- Letter/reference date, where applicable.
- Other recipient details required by the template.

### FR-05 Bank information

- Each transaction stores the applicable bank and branch.
- A reusable bank/branch list may be implemented to reduce repeated typing if the office approves it.

### FR-06 Project entries

- One transaction supports multiple project entries.
- Each project has a description and amount.
- Users can add, edit, and remove project entries before finalization.
- The system calculates the project total.
- The system flags a mismatch between project total and transaction amount.
- The office must decide whether a mismatch blocks saving, blocks validation, or only displays a warning.

### FR-07 Document and contact information

Capture document number, applicable dates, contact-person information, and signatory details required by the approved template.

### FR-08 Notice generation

- Generate a notice from the saved transaction.
- Use the approved NADAI layout.
- Generate a QR code for the notice.
- Print the QR code directly on the notice.
- Produce a PDF.
- Retain successfully generated documents for retrieval.

### FR-09 Combined PDF

- Users can select multiple successfully generated notices.
- The system merges the selected PDFs into one downloadable PDF.
- Each notice retains its own content, document number, and QR code.
- Invalid or missing source PDFs must be rejected with a clear error.

### FR-10 Search and filtering

Provide practical search and filters. Candidate fields include LGSF type, fund number, LGU, document number, bank/branch, date range, and status. Final filters are subject to office confirmation.

### FR-11 Excel export

- Export filtered or selected transaction records to an Excel-compatible workbook.
- Confirm the required columns and layout with the office.
- If project data is included, make the one-to-many transaction/project relationship clear.

### FR-12 Basic audit trail

Record key events where required, such as transaction creation/update, notice generation, combined PDF generation, user, and timestamp.

---

## 7. Scope

### In scope for the one-month MVP

- Authentication.
- Basic dashboard.
- Transaction create/view/update/list.
- Fund and LGU/recipient data capture.
- Bank/branch data capture.
- Multiple project entries per transaction.
- Required-field and amount validation.
- Notice generation from the existing template.
- QR code printed on each notice.
- Generated PDF storage and retrieval.
- Multi-select and combined PDF generation.
- Search and filters.
- Excel export.
- Basic audit logging if time permits and office requirements are clear.

### Not committed to the MVP

- Public QR verification portal.
- Email notifications or automatic email delivery.
- Bank or external government-system integrations.
- Complex multi-level approval workflows.
- Advanced analytics.
- Mobile application.
- Automated OCR/extraction from scanned source documents.
- Multiple-template administration unless required.
- Generation of the separate bank arrangement paper until confirmed.

---

## 8. Success Criteria

The MVP is successful when:

- Authorized users can securely access the application.
- Users can encode and maintain independent LGU transactions.
- Each transaction can contain multiple projects.
- The system applies confirmed validation rules.
- A saved transaction can generate a readable notice using the approved template.
- Every generated notice has its own QR code.
- Generated notices can be retrieved.
- Multiple valid notices can be combined into one PDF without losing their QR codes or layout.
- Users can search/filter records and export applicable records to Excel.
- Designated office personnel accept the workflow and generated document output.

---

## 9. Open Questions Requiring Office Confirmation

Do not treat the following as settled requirements until the office confirms them:

1. What exact fields are mandatory for each LGSF type?
2. Are FA and NDRRF the only LGSF types in scope?
3. How is the fund number assigned?
4. What is the official document-number format and who assigns it?
5. Can a document number be changed or reused after generation?
6. What are the rules for amount in words, decimals, rounding, and project-total reconciliation?
7. Is a separate employee required to validate or approve a transaction?
8. Must the original Central Office source document be uploaded and attached to each transaction?
9. Must the system generate the bank arrangement paper, or does that remain outside the system?
10. Should the QR code contain only a unique reference, or open an internal/public verification page?
11. What columns and layout are required for Excel export?
12. Where will the application be hosted, and what server software/permissions are available?
13. What are the office's backup, retention, and access-control requirements?

---

## 10. Constraints

- Target delivery period is one month.
- The existing NADAI notice template is the basis for document output.
- One fund transaction corresponds to one LGU notice.
- The primary consolidated output is one PDF containing selected notices.
- QR code must be printed on each notice.
- Unconfirmed features must not be allowed to displace the core MVP.
