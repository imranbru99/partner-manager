# Quietwest

Open Quietwest when the desk in Sydney needs Partner Manager handled beside payroll, vendors, and the week's cash.

![Dashboard of Quietwest](docs/screenshots/dashboard.svg)

Partner Manager is the local business desk Quietwest runs in Sydney, Australia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AUD. Tax is seeded as GST at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quietwest
- Admin at `/admin` with a dashboard that counts every book in AUD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUIE-0965`
- Three roles: owner, lead, and floor
- Sample rows that name Quietwest and are not the rows of another app
- Chat on the public site
- Australia profile: AUD, GST 10%, timezone Australia/Sydney, locale en_AU, address 1065 George Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quietwest uses Partner Manager to keep the day's work in Sydney: the main record, the people who pay, the money in AUD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUIE-0965`

This copy is seeded for Australia (AUD, GST 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quietwest only.

## Books

### Partner Manager

Table `b0965_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Location** (`location_name`, string)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Partner Manager record 1 · Elena Silva Quietwest · Quietwest · 3975.00
- Partner Manager record 2 · Jonas Horvat Quietwest · Quietwest · 3999.00
- Partner Manager record 3 · Ines Silva Quietwest · Quietwest · 4023.00
- Partner Manager record 4 · Hugo Horvat Quietwest · Quietwest · 4047.00

### Accounts · Partner Manager

Table `b0965_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Channel** (`channel_name`, string)
- **Location** (`location_name`, string)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Partner Manager party 1 · Greta Silva Quietwest · Quietwest · 3986.00
- Partner Manager party 2 · Luca Horvat Quietwest · Quietwest · 4010.00
- Partner Manager party 3 · Freya Silva Quietwest · Quietwest · 4034.00
- Partner Manager party 4 · Mateo Horvat Quietwest · Quietwest · 4058.00

### Money · Quietwest

Table `b0965_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Partner Manager cash 1 · Clara Silva Quietwest · Quietwest · 3997.00
- Partner Manager cash 2 · Soren Horvat Quietwest · Quietwest · 4021.00
- Partner Manager cash 3 · Petra Silva Quietwest · Quietwest · 4045.00
- Partner Manager cash 4 · Nolan Horvat Quietwest · Quietwest · 4069.00

### Crew · Sydney

Table `b0965_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Partner Manager crew 1 · Elena Silva Quietwest · Quietwest · 4008.00
- Partner Manager crew 2 · Jonas Horvat Quietwest · Quietwest · 4032.00
- Partner Manager crew 3 · Ines Silva Quietwest · Quietwest · 4056.00
- Partner Manager crew 4 · Hugo Horvat Quietwest · Quietwest · 4080.00

### Suppliers · Partner Manager

Table `b0965_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Partner Manager supply 1 · Greta Silva Quietwest · Quietwest · 4019.00
- Partner Manager supply 2 · Luca Horvat Quietwest · Quietwest · 4043.00
- Partner Manager supply 3 · Freya Silva Quietwest · Quietwest · 4067.00
- Partner Manager supply 4 · Mateo Horvat Quietwest · Quietwest · 4091.00

### Diary · Quietwest

Table `b0965_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Partner Manager diary 1 · Clara Silva Quietwest · Quietwest · 4030.00
- Partner Manager diary 2 · Soren Horvat Quietwest · Quietwest · 4054.00
- Partner Manager diary 3 · Petra Silva Quietwest · Quietwest · 4078.00
- Partner Manager diary 4 · Nolan Horvat Quietwest · Quietwest · 4102.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quietwest Owner | admin@example.com | password | Every book, settings, and users |
| Elena Silva Quietwest | manager@partner-manager.test | password | Money, crew, and suppliers |
| Jonas Horvat Quietwest | staff@partner-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Partner Manager**. The first sample already there is “Partner Manager record 1 · Elena Silva Quietwest · Quietwest”.
3. The lead checks **Money · Quietwest** and marks what was paid.
4. Crew changes go on **Crew · Sydney**. Supplier changes go on **Suppliers · Partner Manager**.
5. The day closes with a line on **Diary · Quietwest**.
6. Settings is where the owner changes the logo, the Australia tax, or the AUD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quietwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quietwest uses it for the desk assistant: draft a reply, summarize **Diary · Quietwest**, or turn a local business note into a customer message in the language of Australia.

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

Quietwest uses it when a AUD document has to print in the script Sydney actually uses. An invoice prefix `QUIE-0965`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Partner Manager stay readable in the local script. A post, a knowledge article, or a record title from **Partner Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quietwest in Sydney
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in AUD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Australia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

