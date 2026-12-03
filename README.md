# Riverandco

Riverandco's Clinic Growth Dashboard is the healthcare record: a customer, a job, a price, and the person who did the work.

![Dashboard of Riverandco](docs/screenshots/dashboard.svg)

Clinic Growth Dashboard is the healthcare desk Riverandco runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Riverandco
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0311`
- Three roles: owner, lead, and floor
- Sample rows that name Riverandco and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 411 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Riverandco uses Clinic Growth Dashboard to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0311`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Riverandco only.

## Books

### Clinic Growth Dashboard

Table `b0311_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Owner** (`owner_name`, string)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Clinic Growth Dashboard record 1 · Hana Sato Riverandco · Riverandco · 1149.00
- Clinic Growth Dashboard record 2 · Kenji Suzuki Riverandco · Riverandco · 1173.00
- Clinic Growth Dashboard record 3 · Mei Sato Riverandco · Riverandco · 1197.00
- Clinic Growth Dashboard record 4 · Sora Suzuki Riverandco · Riverandco · 1221.00

### Accounts · Clinic Growth Dashboard

Table `b0311_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Consent** (`consent_on_file`, bool)
- **Customer since** (`since_on`, date)

Sample rows already loaded:

- Clinic Growth Dashboard party 1 · Minh Sato Riverandco · Riverandco · 1160.00
- Clinic Growth Dashboard party 2 · Aya Suzuki Riverandco · Riverandco · 1184.00
- Clinic Growth Dashboard party 3 · Wei Sato Riverandco · Riverandco · 1208.00
- Clinic Growth Dashboard party 4 · Haruto Suzuki Riverandco · Riverandco · 1232.00

### Money · Riverandco

Table `b0311_cash`.

- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Clinic Growth Dashboard cash 1 · Linh Sato Riverandco · Riverandco · 1171.00
- Clinic Growth Dashboard cash 2 · Jiwoo Suzuki Riverandco · Riverandco · 1195.00
- Clinic Growth Dashboard cash 3 · An Sato Riverandco · Riverandco · 1219.00
- Clinic Growth Dashboard cash 4 · Riku Suzuki Riverandco · Riverandco · 1243.00

### Crew · Osaka

Table `b0311_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Clinic Growth Dashboard crew 1 · Hana Sato Riverandco · Riverandco · 1182.00
- Clinic Growth Dashboard crew 2 · Kenji Suzuki Riverandco · Riverandco · 1206.00
- Clinic Growth Dashboard crew 3 · Mei Sato Riverandco · Riverandco · 1230.00
- Clinic Growth Dashboard crew 4 · Sora Suzuki Riverandco · Riverandco · 1254.00

### Suppliers · Clinic Growth Dashboard

Table `b0311_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Clinic Growth Dashboard supply 1 · Minh Sato Riverandco · Riverandco · 1193.00
- Clinic Growth Dashboard supply 2 · Aya Suzuki Riverandco · Riverandco · 1217.00
- Clinic Growth Dashboard supply 3 · Wei Sato Riverandco · Riverandco · 1241.00
- Clinic Growth Dashboard supply 4 · Haruto Suzuki Riverandco · Riverandco · 1265.00

### Diary · Riverandco

Table `b0311_diary`.

- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Clinic Growth Dashboard diary 1 · Linh Sato Riverandco · Riverandco · 1204.00
- Clinic Growth Dashboard diary 2 · Jiwoo Suzuki Riverandco · Riverandco · 1228.00
- Clinic Growth Dashboard diary 3 · An Sato Riverandco · Riverandco · 1252.00
- Clinic Growth Dashboard diary 4 · Riku Suzuki Riverandco · Riverandco · 1276.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Riverandco Owner | admin@example.com | password | Every book, settings, and users |
| Hana Sato Riverandco | manager@clinic-growth-dashboard.test | password | Money, crew, and suppliers |
| Kenji Suzuki Riverandco | staff@clinic-growth-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Growth Dashboard**. The first sample already there is “Clinic Growth Dashboard record 1 · Hana Sato Riverandco · Riverandco”.
3. The lead checks **Money · Riverandco** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Clinic Growth Dashboard**.
5. The day closes with a line on **Diary · Riverandco**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Riverandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Riverandco uses it for the desk assistant: draft a reply, summarize **Diary · Riverandco**, or turn a healthcare note into a customer message in the language of Japan.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Riverandco uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `RIVE-0311`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Growth Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Growth Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Riverandco in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in JPY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Japan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

