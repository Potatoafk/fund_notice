# Design Guide

## NADAI Notice Generation System

**Status:** Initial design direction — confirm with the office before treating as final.

---

## 1. Design Goals

The application is an internal administrative tool. The interface should prioritize:

- Accuracy over decoration.
- Clear forms and labels.
- Fast data entry.
- Readable tables.
- Predictable navigation.
- Clear validation and error messages.
- A professional, restrained visual style suitable for a government-office workflow.

The interface should not imitate or redesign the official NADAI notice. The generated notice must follow the office-approved source template.

---

## 2. Visual Direction

Use a clean, professional administrative dashboard.

Suggested characteristics:

- Light neutral page background.
- White or near-white content surfaces.
- Dark, high-contrast text.
- One restrained primary accent color.
- Subtle borders and restrained shadows.
- Consistent spacing and alignment.
- Minimal decorative gradients, animations, or oversized visual elements.

The exact brand colors must be confirmed against office branding or an existing approved application. Do not invent official BTr brand colors or logos.

---

## 3. Typography

Use a highly readable sans-serif interface font. Suitable options include the system UI font stack or an installed font such as Inter, if approved and available.

Suggested hierarchy:

- Page title: clear and moderately prominent.
- Section heading: distinct but compact.
- Form label: readable and consistent.
- Helper text: smaller, but still legible.
- Table content: compact enough for administrative data without becoming difficult to read.
- Monetary values and document numbers: use consistent alignment and formatting.

Do not use decorative display fonts for forms or tables.

The typography inside generated NADAI notices must come from the approved Word template and must not be changed merely to match the web interface.

---

## 4. Layout and Navigation

Suggested main layout:

- Sidebar navigation for Dashboard, Transactions, Notices, and Reports.
- Main content area with page title and primary action.
- Consistent content width and spacing.
- Responsive behavior for smaller screens, while prioritizing desktop use.

### Navigation

1. Dashboard
2. Fund Transactions
3. Generated Notices
4. Reports / Excel Export
5. User Management (administrator only, if needed)

---

## 5. Page Design Guidance

### Dashboard

Keep it simple:

- Total transactions.
- Generated notices.
- Pending/draft counts only if the office approves status definitions.
- Quick action to create a transaction.
- Recent transactions or notices, if useful.

Avoid charts and advanced analytics in the first release.

### Transaction list

- Clear table headers.
- Search field near the top.
- Filters grouped logically.
- Visible document number and LGU.
- Amounts consistently formatted and right-aligned.
- Actions grouped consistently.
- Avoid placing too many columns on screen; use a details page for less frequently viewed information.

### Create/edit transaction form

Use clear sections:

1. Fund Information
2. LGU and Recipient
3. Bank and Branch
4. Financial References
5. Project Breakdown
6. Document Details
7. Contact and Signatory

For multiple projects, use a repeatable row/table with project description and amount. Show the calculated total and any mismatch clearly.

### Transaction details

Display information in the same logical groups as the form. Include project breakdown and generated-document history.

### Generated notices

- Show LGU, document number, date, amount, and generation status where available.
- Make individual PDF review accessible.
- Make multi-selection and combined PDF action clear.
- Show a useful error when one selected document cannot be included.

### Excel export

Make the current filter/selection scope clear before export so users know which records will be included.

---

## 6. Components and Interaction

Use consistent components for:

- Buttons and links.
- Form inputs and select controls.
- Date inputs.
- Repeatable project rows.
- Tables and pagination.
- Status indicators.
- Confirmation dialogs for destructive actions.
- Toast/inline feedback.
- Empty, loading, and error states.

Avoid ambiguous icon-only actions unless a tooltip or accessible label is provided.

---

## 7. Form Usability

- Label every field.
- Mark required fields clearly.
- Group related fields.
- Use sensible input types and formatting.
- Preserve entered values when validation fails.
- Show validation messages next to the relevant field.
- Avoid making users re-enter the entire form after an error.
- Make project add/remove actions obvious.
- Show calculated amounts without implying that a calculation replaces official validation.

---

## 8. Accessibility and Responsiveness

- Maintain sufficient text/background contrast.
- Ensure keyboard navigation for forms and tables.
- Use visible focus states.
- Associate labels with inputs.
- Do not rely on color alone to communicate errors or statuses.
- Keep the interface usable at common desktop widths.
- Ensure smaller screens do not hide essential actions, even if desktop is the primary environment.

---

## 9. Design Constraints

- Do not alter the official notice template's layout or wording without approval.
- Do not add visual complexity that slows down encoding.
- Do not use color as the only indicator of transaction status.
- Do not hide important financial values behind hover-only interactions.
- Do not use fake data in production screens.
- Use approved sample data during development demonstrations.
