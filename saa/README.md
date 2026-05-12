# SAA — Smart Accounting Analysis
### Setup & Installation Guide

---

## Prerequisites

- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js 20+ & npm
- Queue worker capability (Supervisor recommended for production)

---

## 1. Install PHP Dependencies

```bash
cd saa
composer install
```

---

## 2. Install Node Dependencies

```bash
npm install
```

---

## 3. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and fill in:

```env
DB_DATABASE=saa_central
DB_USERNAME=root
DB_PASSWORD=your_password

EXACT_CLIENT_ID=your_exact_client_id
EXACT_CLIENT_SECRET=your_exact_secret
EXACT_REDIRECT_URI=http://saa.test/exact/callback

OPENAI_API_KEY=sk-...
OPENAI_MODEL=gpt-4o
```

---

## 4. Database Setup

```bash
# Run central DB migrations (tenants, users, companies)
php artisan migrate --path=database/migrations/central

# Seed demo data
php artisan db:seed
```

**Demo credentials:**
| Role | Email | Password |
|---|---|---|
| Admin | admin@saa.test | password |
| Accountant | jan@saa.test | password |
| Jr. Accountant | sophie@saa.test | password |

---

## 5. Build Frontend Assets

```bash
# Development (with hot reload)
npm run dev

# Production build
npm run build
```

---

## 6. Start Queue Worker

Background jobs (transaction fetch, company provisioning, AI report generation) require a queue worker:

```bash
php artisan queue:work --queue=default --tries=3
```

For production, use Supervisor to keep this running.

---

## 7. Local DNS (Subdomain Routing)

Add to your `/etc/hosts` (or Windows `%WinDir%\system32\drivers\etc\hosts`):

```
127.0.0.1  saa.test
127.0.0.1  demo.saa.test
```

---

## 8. Exact Online App Registration

1. Go to https://apps.exactonline.com/
2. Create a new app (Private App for single firm use)
3. Set callback URL to: `http://saa.test/exact/callback`
4. Copy **Client ID** and **Client Secret** to `.env`

---

## Architecture

```
saa_central DB          company_1 DB        company_2 DB
├── tenants             ├── transactions    ├── transactions
├── domains             ├── gl_accounts     ├── gl_accounts
├── users               ├── agg_balances    ├── agg_balances
└── companies           ├── flags           └── ...
                        ├── documents
                        ├── report_summaries
                        └── reports
```

**Key Services:**
- `ExactService` — OAuth2 + all Exact API calls
- `ReportEngine` — Balance aggregation, variance, GL tree
- `AiAnalysisService` — GPT-4o per-flag + final report

**Key Jobs:**
- `ProvisionCompanyDatabaseJob` — Creates company DB + runs migrations
- `FetchTransactionsJob` — Imports GL lines from Exact
- `GenerateReportJob` — Fetches docs + AI analysis pipeline

---

## Module URLs

| Module | URL |
|---|---|
| Dashboard | `/dashboard` |
| Connect Exact | `/accounting-integration/connect` |
| Import Companies | `/accounting-integration/companies` |
| Companies | `/companies` |
| Reports | `/companies/{id}/reports` |
| Period Comparison | `/companies/{id}/reports/compare` |
| Users (Admin) | `/users` |
