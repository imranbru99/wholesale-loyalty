# Pioneerdock

Wholesale Loyalty at Pioneerdock is how a Taipei warehouse opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Pioneerdock](docs/screenshots/dashboard.svg)

Wholesale Loyalty is the wholesale desk Pioneerdock runs in Taipei, Taiwan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in TWD. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pioneerdock
- Admin at `/admin` with a dashboard that counts every book in TWD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PION-0820`
- Three roles: owner, lead, and floor
- Sample rows that name Pioneerdock and are not the rows of another app
- Chat on the public site
- Taiwan profile: TWD, VAT 5%, timezone Asia/Taipei, locale zh_TW, address 920 Zhongxiao East Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pioneerdock uses Wholesale Loyalty to keep the day's work in Taipei: the main record, the people who pay, the money in TWD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PION-0820`

This copy is seeded for Taiwan (TWD, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pioneerdock only.

## Books

### Wholesale Loyalty

Table `b0820_record`.

- **Member code** (`member_code`, string)
- **Points** (`points_balance`, int)
- **Last visit** (`last_visit_on`, date)
- **Reference** (`reference_code`, string)
- **Balance** (`balance_due`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Wholesale Loyalty record 1 · Hana Pham Pioneerdock · Pioneerdock · 1220.00
- Wholesale Loyalty record 2 · Kenji Tan Pioneerdock · Pioneerdock · 1244.00
- Wholesale Loyalty record 3 · Mei Pham Pioneerdock · Pioneerdock · 1268.00
- Wholesale Loyalty record 4 · Sora Tan Pioneerdock · Pioneerdock · 1292.00

### Accounts · Wholesale Loyalty

Table `b0820_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)
- **Balance** (`balance_due`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Wholesale Loyalty party 1 · Minh Pham Pioneerdock · Pioneerdock · 1231.00
- Wholesale Loyalty party 2 · Aya Tan Pioneerdock · Pioneerdock · 1255.00
- Wholesale Loyalty party 3 · Wei Pham Pioneerdock · Pioneerdock · 1279.00
- Wholesale Loyalty party 4 · Haruto Tan Pioneerdock · Pioneerdock · 1303.00

### Money · Pioneerdock

Table `b0820_cash`.

- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Wholesale Loyalty cash 1 · Linh Pham Pioneerdock · Pioneerdock · 1242.00
- Wholesale Loyalty cash 2 · Jiwoo Tan Pioneerdock · Pioneerdock · 1266.00
- Wholesale Loyalty cash 3 · An Pham Pioneerdock · Pioneerdock · 1290.00
- Wholesale Loyalty cash 4 · Riku Tan Pioneerdock · Pioneerdock · 1314.00

### Crew · Taipei

Table `b0820_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Wholesale Loyalty crew 1 · Hana Pham Pioneerdock · Pioneerdock · 1253.00
- Wholesale Loyalty crew 2 · Kenji Tan Pioneerdock · Pioneerdock · 1277.00
- Wholesale Loyalty crew 3 · Mei Pham Pioneerdock · Pioneerdock · 1301.00
- Wholesale Loyalty crew 4 · Sora Tan Pioneerdock · Pioneerdock · 1325.00

### Suppliers · Wholesale Loyalty

Table `b0820_supply`.

- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)

Sample rows already loaded:

- Wholesale Loyalty supply 1 · Minh Pham Pioneerdock · Pioneerdock · 1264.00
- Wholesale Loyalty supply 2 · Aya Tan Pioneerdock · Pioneerdock · 1288.00
- Wholesale Loyalty supply 3 · Wei Pham Pioneerdock · Pioneerdock · 1312.00
- Wholesale Loyalty supply 4 · Haruto Tan Pioneerdock · Pioneerdock · 1336.00

### Diary · Pioneerdock

Table `b0820_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Wholesale Loyalty diary 1 · Linh Pham Pioneerdock · Pioneerdock · 1275.00
- Wholesale Loyalty diary 2 · Jiwoo Tan Pioneerdock · Pioneerdock · 1299.00
- Wholesale Loyalty diary 3 · An Pham Pioneerdock · Pioneerdock · 1323.00
- Wholesale Loyalty diary 4 · Riku Tan Pioneerdock · Pioneerdock · 1347.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pioneerdock Owner | admin@example.com | password | Every book, settings, and users |
| Hana Pham Pioneerdock | manager@wholesale-loyalty.test | password | Money, crew, and suppliers |
| Kenji Tan Pioneerdock | staff@wholesale-loyalty.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Loyalty**. The first sample already there is “Wholesale Loyalty record 1 · Hana Pham Pioneerdock · Pioneerdock”.
3. The lead checks **Money · Pioneerdock** and marks what was paid.
4. Crew changes go on **Crew · Taipei**. Supplier changes go on **Suppliers · Wholesale Loyalty**.
5. The day closes with a line on **Diary · Pioneerdock**.
6. Settings is where the owner changes the logo, the Taiwan tax, or the TWD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pioneerdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pioneerdock uses it for the desk assistant: draft a reply, summarize **Diary · Pioneerdock**, or turn a wholesale note into a customer message in the language of Taiwan.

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

Pioneerdock uses it when a TWD document has to print in the script Taipei actually uses. An invoice prefix `PION-0820`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Loyalty stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Loyalty** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pioneerdock in Taipei
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in TWD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Taiwan and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

