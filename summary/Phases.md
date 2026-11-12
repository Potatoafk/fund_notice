# Development Phases

## NADAI Notice Generation System

**Delivery target:** One month  
**Approach:** Small, testable increments with the document-generation risk tested first.

---

## Phase 0 — Requirements and Technical Validation

**Timing:** Day 1 to end of Week 1

### Tasks

- Review the official NADAI template and identify every required field.
- Confirm LGSF types and fund-number rules.
- Confirm document-number assignment and uniqueness rules.
- Confirm amount-in-words, decimal, rounding, and project-total rules.
- Confirm whether source-document upload is required.
- Confirm whether bank arrangement paper generation is in scope.
- Confirm deployment environment and LibreOffice availability.
- Create the Laravel application using the selected React + Inertia starter kit.
- Configure the database and authentication.
- Test DOCX field replacement, project table handling, QR insertion, and PDF conversion using the actual template.

### Deliverables

- Requirements questions answered or explicitly tracked as unresolved.
- Running application skeleton.
- Login working.
- Initial database connection and migrations.
- Successful document-generation proof of concept using the actual template.

### Exit criteria

Do not proceed as though document generation is solved until a representative DOCX has been populated and converted to a PDF that has been visually checked.

---

## Phase 1 — Transaction Data Management

**Timing:** Week 2

### Tasks

- Implement transaction model and migration.
- Implement project model and relationship.
- Build transaction list page.
- Build create and edit forms.
- Add fund, LGU, recipient, bank, financial reference, contact, and signatory fields confirmed by the office.
- Implement repeatable project rows.
- Implement server-side validation.
- Calculate project totals.
- Implement office-approved mismatch behavior.
- Add transaction details page.

### Deliverables

- Users can create, view, and update independent LGU transactions.
- Each transaction supports multiple projects.
- Transaction and project data persist correctly.

### Exit criteria

Demonstrate two separate LGU transactions with different recipients, branches, amounts, and project breakdowns. Editing one must not alter the other.

---

## Phase 2 — Individual Notice Generation

**Timing:** Week 3

### Tasks

- Implement notice-generation service.
- Map saved transaction fields to the approved template.
- Generate a unique QR reference.
- Insert the QR code into the notice.
- Convert completed DOCX to PDF.
- Store generated PDF and metadata.
- Implement preview/open/download behavior.
- Handle generation errors and regeneration/version rules.
- Test long names, multiple projects, page breaks, and amount formatting.

### Deliverables

- A saved transaction can generate its own NADAI notice PDF.
- The notice contains the correct transaction data and a visible QR code.
- The generated PDF can be retrieved.

### Exit criteria

Designated personnel review representative PDFs and confirm the content and layout are acceptable.

---

## Phase 3 — Notice Management and Combined PDF

**Timing:** Week 4

### Tasks

- Build generated-notice list.
- Add search and filters.
- Add multi-select controls.
- Implement server-side authorization for selected documents.
- Validate source PDFs before merging.
- Merge selected PDFs into one combined PDF.
- Preserve selection order if required.
- Provide combined PDF download.
- Add basic audit logging if time and requirements permit.

### Deliverables

- Users can find generated notices.
- Users can select multiple notices and download one combined PDF.
- Each notice retains its own content and QR code.

### Exit criteria

Successfully combine at least two notices with different LGUs and confirm both remain readable and correct.

---

## Phase 4 — Excel Export, Testing, and Handover

**Timing:** End of Week 4 (overlaps with Phase 3 where practical)

### Tasks

- Implement filtered/selected Excel export.
- Confirm export columns with the office.
- Run functional and document-accuracy tests.
- Fix high-priority defects.
- Confirm access controls and file-storage behavior.
- Prepare basic user instructions.
- Demonstrate the complete workflow to designated office personnel.
- Record known limitations and future recommendations.

### Deliverables

- Excel export.
- Tested MVP.
- Basic user guide or handover notes.
- Final demonstration and acceptance feedback.

### Exit criteria

The office can complete the core workflow from encoding a transaction through generating an individual notice and a combined PDF, then retrieve/export records.

---

## Priority Order

If time becomes limited, prioritize in this order:

1. Correct transaction data capture.
2. Correct individual notice generation using the approved template.
3. QR code on every notice.
4. Combined PDF generation.
5. Search and filtering.
6. Excel export.
7. Dashboard polish and optional audit enhancements.

Do not sacrifice document accuracy to finish optional UI features.

---

## Deferred Work

Only schedule these after the MVP or when explicitly required:

- Public QR verification portal.
- Email delivery.
- External bank/government integrations.
- Complex approval workflow.
- Advanced analytics.
- Mobile app.
- OCR or automated extraction from source scans.
- Bank arrangement paper generation until scope is confirmed.
