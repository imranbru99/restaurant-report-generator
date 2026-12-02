# Anchordesk

Anchordesk's Restaurant Report Generator is the restaurant record: a customer, a job, a price, and the person who did the work.

![Dashboard of Anchordesk](docs/screenshots/dashboard.svg)

Restaurant Report Generator is the restaurant desk Anchordesk runs in Osaka, Japan. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in JPY. Tax is seeded as Consumption tax at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Anchordesk
- Admin at `/admin` with a dashboard that counts every book in JPY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ANCH-0127`
- Three roles: owner, lead, and floor
- Sample rows that name Anchordesk and are not the rows of another app
- Chat on the public site
- Japan profile: JPY, Consumption tax 10%, timezone Asia/Tokyo, locale ja_JP, address 227 Midosuji
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Anchordesk uses Restaurant Report Generator to keep the day's work in Osaka: the main record, the people who pay, the money in JPY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Consumption tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ANCH-0127`

This copy is seeded for Japan (JPY, Consumption tax 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Anchordesk only.

## Books

### Restaurant Report Generator

Table `b0127_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Restaurant Report Generator record 1 · Hana Tran Anchordesk · Anchordesk · 2453.00
- Restaurant Report Generator record 2 · Kenji Nguyen Anchordesk · Anchordesk · 2477.00
- Restaurant Report Generator record 3 · Mei Tran Anchordesk · Anchordesk · 2501.00
- Restaurant Report Generator record 4 · Sora Nguyen Anchordesk · Anchordesk · 2525.00

### Accounts · Restaurant Report Generator

Table `b0127_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Open balance** (`open_balance`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Restaurant Report Generator party 1 · Minh Tran Anchordesk · Anchordesk · 2464.00
- Restaurant Report Generator party 2 · Aya Nguyen Anchordesk · Anchordesk · 2488.00
- Restaurant Report Generator party 3 · Wei Tran Anchordesk · Anchordesk · 2512.00
- Restaurant Report Generator party 4 · Haruto Nguyen Anchordesk · Anchordesk · 2536.00

### Money · Anchordesk

Table `b0127_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Restaurant Report Generator cash 1 · Linh Tran Anchordesk · Anchordesk · 2475.00
- Restaurant Report Generator cash 2 · Jiwoo Nguyen Anchordesk · Anchordesk · 2499.00
- Restaurant Report Generator cash 3 · An Tran Anchordesk · Anchordesk · 2523.00
- Restaurant Report Generator cash 4 · Riku Nguyen Anchordesk · Anchordesk · 2547.00

### Crew · Osaka

Table `b0127_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Restaurant Report Generator crew 1 · Hana Tran Anchordesk · Anchordesk · 2486.00
- Restaurant Report Generator crew 2 · Kenji Nguyen Anchordesk · Anchordesk · 2510.00
- Restaurant Report Generator crew 3 · Mei Tran Anchordesk · Anchordesk · 2534.00
- Restaurant Report Generator crew 4 · Sora Nguyen Anchordesk · Anchordesk · 2558.00

### Suppliers · Restaurant Report Generator

Table `b0127_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Restaurant Report Generator supply 1 · Minh Tran Anchordesk · Anchordesk · 2497.00
- Restaurant Report Generator supply 2 · Aya Nguyen Anchordesk · Anchordesk · 2521.00
- Restaurant Report Generator supply 3 · Wei Tran Anchordesk · Anchordesk · 2545.00
- Restaurant Report Generator supply 4 · Haruto Nguyen Anchordesk · Anchordesk · 2569.00

### Diary · Anchordesk

Table `b0127_diary`.

- **Entry** (`entry_title`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Restaurant Report Generator diary 1 · Linh Tran Anchordesk · Anchordesk · 2508.00
- Restaurant Report Generator diary 2 · Jiwoo Nguyen Anchordesk · Anchordesk · 2532.00
- Restaurant Report Generator diary 3 · An Tran Anchordesk · Anchordesk · 2556.00
- Restaurant Report Generator diary 4 · Riku Nguyen Anchordesk · Anchordesk · 2580.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Anchordesk Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tran Anchordesk | manager@restaurant-report-generator.test | password | Money, crew, and suppliers |
| Kenji Nguyen Anchordesk | staff@restaurant-report-generator.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Restaurant Report Generator**. The first sample already there is “Restaurant Report Generator record 1 · Hana Tran Anchordesk · Anchordesk”.
3. The lead checks **Money · Anchordesk** and marks what was paid.
4. Crew changes go on **Crew · Osaka**. Supplier changes go on **Suppliers · Restaurant Report Generator**.
5. The day closes with a line on **Diary · Anchordesk**.
6. Settings is where the owner changes the logo, the Japan tax, or the JPY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Anchordesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Anchordesk uses it for the desk assistant: draft a reply, summarize **Diary · Anchordesk**, or turn a restaurant note into a customer message in the language of Japan.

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

Anchordesk uses it when a JPY document has to print in the script Osaka actually uses. An invoice prefix `ANCH-0127`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Restaurant Report Generator stay readable in the local script. A post, a knowledge article, or a record title from **Restaurant Report Generator** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Anchordesk in Osaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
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

