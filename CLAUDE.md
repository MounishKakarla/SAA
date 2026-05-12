# SAA Accounting Portal
### Project Documentation and Specification — v1.0

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Business Context](#2-business-context)
3. [Technology Stack](#3-technology-stack)
4. [Multi-Tenancy Architecture](#4-multi-tenancy-architecture)
5. [Accounting Standards](#5-accounting-standards)
6. [User Roles and Permissions](#6-user-roles-and-permissions)
7. [Recommended Onboarding Order](#7-recommended-onboarding-order)
8. [Module Breakdown](#8-module-breakdown)
9. [Data Fetching Behaviour](#9-data-fetching-behaviour)
10. [Data Architecture](#10-data-architecture)
11. [Core Workflows](#11-core-workflows)
12. [Report Generation and AI Analysis](#12-report-generation-and-ai-analysis)
13. [GL Account Classification Structure](#13-gl-account-classification-structure)
14. [Security](#14-security)
15. [Bulk Operations](#15-bulk-operations)
16. [Report Sharing](#16-report-sharing)
17. [UI and Wireframe Reference](#17-ui-and-wireframe-reference)
18. [Development Phases](#18-development-phases)

---

## 1. Project Overview

The SAA Accounting Portal is a multi-tenant SaaS application built by CubeWorks. It is designed exclusively for internal use by accounting firms in the Netherlands — there is no client-facing login. Each accounting firm gets its own subdomain in the format firmname.saa-portal.com and its own fully isolated database.

The platform connects to accounting software (Exact Online in v1.0) to pull financial transaction data, then uses AI to generate structured period-comparison reports backed by invoice evidence. The architecture is explicitly designed to be extensible so that future accounting software providers such as Tally, QuickBooks, AFAS, and others can be added without making core structural changes to the system.

The platform is built on top of the Cubeworks Base Project, which is a PHP Laravel multi-tenancy foundation. The SAA project extends it with three new modules: Accounting Integration, Companies, and Reports, alongside the existing Users module.

---

## 2. Business Context

Accounting firms in the Netherlands manage multiple client companies through bookkeeping software called Exact Online. Each client company is uniquely identified in Exact by a Division ID. Accountants within the firm connect to Exact using their own credentials and post transaction details for the companies they are assigned to.

Each transaction line carries metadata including the financial year, period, amount, whether it is a debit or credit, whether it belongs to the Profit and Loss statement or the Balance Sheet, the transaction type, journal, VAT, document number, document reference, and the GL Account Code. The GL Account Code is the key field that links every transaction to a position in the firm's chart of accounts.

Dutch accounting firms follow one of two classification standards — GBR or RGS — for structuring their Profit and Loss statements and Balance Sheets. These standards determine how GL Account Codes are grouped into categories and subcategories when generating reports.

The core purpose of the SAA platform is to compare financial periods, detect GL Accounts where balances have changed significantly, retrieve the underlying invoice documents for those accounts, and use AI to explain what caused the differences.

---

## 3. Technology Stack

| Layer | Technology |
|---|---|
| Backend | PHP Laravel |
| Frontend | Laravel Livewire |
| Database | MySQL |
| Accounting Integration (v1.0) | Exact Online API |
| AI Analysis | LLM for report generation |
| Base Framework | Cubeworks Base Project (multi-tenancy) |

---

## 4. Multi-Tenancy Architecture

Each accounting firm is a tenant on the platform. A tenant has its own subdomain (for example, firmname.saa-portal.com) and its own isolated MySQL database. This isolation is managed by the Cubeworks Base Project and ensures that no data is shared or visible across firms.

Within each tenant, every client company that is onboarded gets its own dedicated database. This company-level database stores all transaction data, GL account mappings, fetched documents, flags, summaries, and generated reports for that company. When a new company is created in the system, this database is provisioned automatically.

```
SaaS Platform
├── Tenant: firm-a.saa-portal.com  →  DB: tenant_firm_a
│   ├── Company DB: company_001
│   ├── Company DB: company_002
│   └── ...
├── Tenant: firm-b.saa-portal.com  →  DB: tenant_firm_b
│   ├── Company DB: company_003
│   └── ...
```

---

## 5. Accounting Standards

Dutch accounting firms follow one of two classification standards when preparing financial statements.

GBR is a three-level hierarchy. Every GL Account Code sits under a Subcategory, and every Subcategory sits under a Category. This gives a structure of Category, then Subcategory, then GL Account Code.

RGS is a four-level hierarchy. It adds one further level called Sub-subcategory between Subcategory and GL Account Code. The full structure is Category, then Subcategory, then Sub-subcategory, then GL Account Code.

The standard used is configured per company. All aggregations, period comparisons, flags, and reports respect the classification standard of the company being analysed. The SAA system stores and applies the correct hierarchy for each company independently.

---

## 6. User Roles and Permissions

The SAA portal has three user roles.

Admins have full access to every part of the system, including user management. They can see and manage all companies within the firm, configure system-wide settings, and perform all operations that Accountants and Jr. Accountants can.

Accountants have full access to everything except user management. They can connect accounting software integrations, manage companies, fetch data, configure thresholds, and generate reports. Their access to companies is based on assignment.

Jr. Accountants can only view and generate reports for the companies they are specifically assigned to. They cannot manage companies, change configurations, connect integrations, or access user management.

| Role | User Management | Accounting Integration | Companies | Reports |
|---|---|---|---|---|
| Admin | Full access | Full access | All companies | All companies |
| Accountant | No access | Full access | Assigned companies | Assigned companies |
| Jr. Accountant | No access | No access | View only, assigned | View and generate, assigned |

Email address is the unique key for each user and is enforced at every entry point — manual creation, bulk import, and API mapping.

---

## 7. Recommended Onboarding Order

The specification calls this out as critical. Onboarding must follow this sequence to avoid validation errors.

The first step is connecting the Exact account through the Accounting Integration module. The second step is importing companies through the mapping wizard. The third step is adding users. The fourth step is assigning user-to-company access. Performing these steps out of order will cause validation errors, particularly if companies or users are created before the integration is established.

---

## 8. Module Breakdown

### 8.1 Accounting Integration

The Accounting Integration module is where accountants connect the SAA platform to their Exact Online account. The connection is made using the accountant's own Exact credentials from within the SAA portal. Once authenticated, the system fetches the list of companies (divisions) that are assigned to that accountant in Exact.

For each fetched company, the accountant can either map it to an existing company already in SAA, or create a new company entry from the fetched data. When a new company is created, the system automatically provisions a dedicated company database and assigns the accountant to that company.

Session tokens from the Exact integration are stored AES-256 encrypted and are never shown in plain text. The Accounting Integration screen displays a truncated form of the token for admin reference only.

### 8.2 Companies

The Companies module lists all companies assigned to the logged-in user. Admins can see and manage all companies across the firm. Accountants see only the companies assigned to them. Jr. Accountants can view only the companies they are assigned to and cannot make changes.

For each company, authorised users can edit the company details and settings, configure the threshold parameters used to determine when a financial difference is significant enough to raise a flag, and trigger a data fetch to pull transaction data from Exact for a specified financial year and period. All fetched data is stored in the company's dedicated database.

Company settings include the accounting standard (GBR or RGS), the Division ID from Exact which serves as the unique key for the company — no two companies can share the same Division ID — the threshold parameters for flagging, and the assigned accountants.

### 8.3 Reports

The Reports module is where users compare financial periods, review flagged variances, and generate AI-powered analysis reports. Reports are never auto-triggered after a data fetch — they are always generated manually by the user. Report generation is asynchronous. The user submits a generation job and receives an email notification when it is complete or when it fails.

Once an AI analysis is generated and stored, it is permanent. It does not re-run when the report is reopened. If invoice evidence needs to be pulled during generation, an active Exact connection is required because the documents are fetched live from Exact at generation time.

Reports can be shared via a read-only link. The recipient does not need an SAA account to view the report, which makes sharing with clients straightforward without granting them portal access.

### 8.4 Users

The Users module is accessible only to Admins. It is used to create, edit, and deactivate user accounts within the firm's tenant, assign roles, and manage which companies each accountant or Jr. Accountant is assigned to. Bulk import and bulk assignment via .xlsx files are supported and are the recommended approach when onboarding a new firm at scale.

---

## 9. Data Fetching Behaviour

All data fetches from Exact are asynchronous. When a user submits a fetch job, they do not wait on screen for it to complete. The system processes the job in the background and sends an email to the user when the fetch is complete or when it fails.

All report data types are always fetched together. There is no per-type selection. A single fetch job pulls Profit and Loss data, Balance Sheet data, GL Transactions, Sales Invoices, Purchase Invoices, and VAT Summary data in one operation. All data is normalised into a consistent internal schema before being stored. This normalisation ensures that reports are consistent in structure regardless of which accounting software provided the data, which makes it straightforward to add future providers without changing the reporting layer.

---

## 10. Data Architecture

### 10.1 Tenant Database

The tenant database is shared across all users of the firm. It stores user accounts with their roles and assignments, company metadata including Division ID, accounting standard, thresholds, and assigned accountants, and the encrypted Exact integration credentials and tokens.

### 10.2 Company Database

One dedicated database is provisioned per company at the time of creation. It stores raw transaction lines fetched from Exact with all their metadata fields, the GL Account Code master list with classification mapping according to the company's GBR or RGS standard, period-level aggregated balances per GL Account Code, documents fetched from Exact linked to GL Account Codes, flag records with the threshold context at the time the flag was raised, per-flag AI-generated summaries, and the final compiled reports.

---

## 11. Core Workflows

### Workflow A — Onboarding a Company

The accountant connects their Exact credentials through the Accounting Integration module. The system fetches all companies assigned to that accountant in Exact. The accountant maps each fetched company to an existing SAA company or creates a new one. When a new company is created, the system provisions its database automatically. The accountant then configures the company settings including the accounting standard and threshold parameters. Finally, the accountant triggers a fetch to pull transaction data for the required financial years and periods.

### Workflow B — Generating a Report

The user selects a company and chooses two or more financial periods to compare. The system aggregates all transaction amounts per GL Account Code for each selected period. It then computes the difference in balance between the periods for each GL Account. Any GL Account where the difference exceeds the company's configured threshold is flagged. For each flagged GL Account, the system fetches all related documents from Exact live at generation time. The AI analyses the documents in the context of each flag and generates a natural language summary explaining the likely cause of the variance. All per-flag summaries are then compiled into a structured final report. The report is stored permanently and an email notification is sent to the user when it is ready.

---

## 12. Report Generation and AI Analysis

Period comparison works by aggregating all transaction lines per GL Account Code for each period. The balance for a GL Account in a period is calculated as the sum of credit amounts minus the sum of debit amounts for that account in that period.

A flag is raised when the absolute difference between the balance of a GL Account in Period A and its balance in Period B exceeds the threshold configured for that company. Each flag record stores the GL Account Code, the full classification path according to GBR or RGS, the balance values for both periods, the computed variance, and the threshold value at the time of flagging.

For each flag, all documents linked to transactions in the relevant GL Account and periods are fetched live from Exact during report generation. This requires an active Exact connection at generation time.

The AI receives the documents and the flag context for each flagged GL Account and produces a natural language explanation of what caused the variance. All per-flag summaries are then passed together to the AI to produce the final structured report. The output format follows a pre-defined structure that is configurable per tenant or per company.

The AI analysis is generated once and stored permanently. It does not re-run when a report is reopened. This is by design to ensure reports remain stable references.

---

## 13. GL Account Classification Structure

The following illustrates how a Profit and Loss statement is structured under the GBR standard. All transaction values for a given GL Account Code within a period are aggregated into a single debit and credit figure before being shown.

```
                                    Debit       Credit
Category 1
  Subcategory 1
      GL Account Code 1             x,xxx       x,xxx
      GL Account Code 2             x,xxx       x,xxx
  Subcategory 2
      GL Account Code 3             x,xxx       x,xxx
      GL Account Code 4             x,xxx       x,xxx

Category 2
  Subcategory 1
      GL Account Code 5             x,xxx       x,xxx
      GL Account Code 6             x,xxx       x,xxx
  Subcategory 2
      GL Account Code 7             x,xxx       x,xxx
      GL Account Code 8             x,xxx       x,xxx
```

Under the RGS standard, a Sub-subcategory level appears between Subcategory and GL Account Code, making the hierarchy one level deeper.

---

## 14. Security

Session tokens from the Exact integration are stored AES-256 encrypted in the database. They are never exposed in plain text anywhere in the application. The Accounting Integration screen shows only a truncated form of the token for admin reference purposes.

Login failure messages are intentionally generic. When a login attempt fails, the error message does not indicate whether the email address, password, or any other specific field was incorrect. This prevents enumeration attacks.

Two-factor authentication is planned but deferred to v2.0.

---

## 15. Bulk Operations

The platform supports bulk import and export via .xlsx files for both user accounts and user-to-company assignments. Before any bulk operation is committed, the system presents a row-level validation preview so the operator can review and correct any issues before data is saved. Bulk import is the recommended approach when onboarding a new firm with many users and companies, as it is significantly faster than manual entry.

---

## 16. Report Sharing

Any generated report can be shared via a read-only link. The recipient of the link does not need an SAA account to view the report. This feature is intended for sharing financial analysis with clients or external parties without granting them access to the SAA portal itself.

---

## 17. UI and Wireframe Reference

The UI for the SAA portal has been designed using wireframes which serve as the authoritative visual reference for all screens. The following screens are covered by the wireframe set.

The login screen is a standard credential entry form. The Accounting Integration screen shows the connected Exact account status, the truncated session token for admin reference, and the list of fetched companies with mapping controls. The Companies list screen shows a filterable table of assigned companies with status indicators and action buttons. The Company detail and settings screen contains form fields for all company configuration including accounting standard, Division ID, assigned users, and threshold parameters. The data fetch screen within a company allows the user to submit a fetch job for a selected financial year and period range and shows the status of past fetch jobs. The Reports list screen shows all generated reports for a company with metadata and access controls. The report generation screen lets the user select comparison periods and submit the generation job. The report viewer renders the final structured report with expandable flag sections and linked invoice evidence. The Users list screen shows all users with their roles and assignment counts. The user creation and edit form supports manual entry of individual users. The bulk import screen includes a template download, file upload, and validation preview table before committing.

All screen layouts, field placements, button labels, and navigation structure follow the wireframe designs. Any deviations from the wireframes require explicit sign-off.

---

## 18. Development Phases

### Phase 1 — Foundation

This phase covers setting up the SAA project on top of the Cubeworks Base multi-tenancy framework, defining the tenant database schema for users, companies, and roles, implementing the Users module with all role-based access rules, and establishing the Exact Online OAuth and credential-based authentication flow.

### Phase 2 — Accounting Integration Module

This phase covers building the full Exact API integration to fetch companies and divisions, implementing the company mapping and creation wizard, automatically provisioning company databases on creation, and building the asynchronous transaction and document fetch pipeline with email notification on completion or failure.

### Phase 3 — Companies Module

This phase covers building the company listing view with role-based filtering, the company detail and settings form, the data fetch submission interface, fetch job status tracking, and storing all normalised fetched data in the company database according to the correct GBR or RGS classification.

### Phase 4 — Report Module, Comparison and Flagging

This phase covers building the period comparison engine that aggregates balances per GL Account Code per period, computing variances between periods, applying company-level thresholds to raise flags, and building the flag management and review interface.

### Phase 5 — Report Module, AI Analysis and Sharing

This phase covers building the live document fetching from Exact for flagged GL Accounts at report generation time, integrating the AI to produce per-flag summaries and the final compiled report, storing reports permanently, building the report viewer, implementing the read-only shareable link, and sending email notifications on report completion or failure.

### Phase 6 — Bulk Operations

This phase covers implementing the .xlsx bulk import for users, the .xlsx bulk import for user-to-company assignments, the row-level validation preview before commit, and the export functionality for both users and assignments.

### Phase 7 — Security Hardening and Testing

This phase covers end-to-end testing of tenant isolation, performance testing with large transaction datasets, validation of report accuracy against manually prepared GBR and RGS statements, security review of multi-tenancy boundaries and Exact credential handling, and confirmation that all error messages meet the generic-only requirement for login failures.

---

Document version: 1.0 | Project: SAA Accounting Portal | Built by CubeWorks