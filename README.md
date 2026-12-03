# Nimbushall

In Paris, Nimbushall runs Convenience Store as the daily book of the desk, from the first quote to the paid invoice.

![Dashboard of Nimbushall](docs/screenshots/dashboard.svg)

Convenience Store is the local business desk Nimbushall runs in Paris, France. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as TVA at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Nimbushall
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `NIMB-0890`
- Three roles: owner, lead, and floor
- Sample rows that name Nimbushall and are not the rows of another app
- Chat on the public site
- France profile: EUR, TVA 20%, timezone Europe/Paris, locale fr_FR, address 990 Rue de Rivoli
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Nimbushall uses Convenience Store to keep the day's work in Paris: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, TVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `NIMB-0890`

This copy is seeded for France (EUR, TVA 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Nimbushall only.

## Books

### Convenience Store

Table `b0890_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Reference** (`reference_code`, string)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Convenience Store record 1 · Elena Horvat Nimbushall · Nimbushall · 2550.00
- Convenience Store record 2 · Jonas Silva Nimbushall · Nimbushall · 2574.00
- Convenience Store record 3 · Ines Horvat Nimbushall · Nimbushall · 2598.00
- Convenience Store record 4 · Hugo Silva Nimbushall · Nimbushall · 2622.00

### Accounts · Convenience Store

Table `b0890_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Customer since** (`since_on`, date)
- **Reference** (`reference_code`, string)
- **Owner** (`owner_name`, string)

Sample rows already loaded:

- Convenience Store party 1 · Greta Horvat Nimbushall · Nimbushall · 2561.00
- Convenience Store party 2 · Luca Silva Nimbushall · Nimbushall · 2585.00
- Convenience Store party 3 · Freya Horvat Nimbushall · Nimbushall · 2609.00
- Convenience Store party 4 · Mateo Silva Nimbushall · Nimbushall · 2633.00

### Money · Nimbushall

Table `b0890_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Convenience Store cash 1 · Clara Horvat Nimbushall · Nimbushall · 2572.00
- Convenience Store cash 2 · Soren Silva Nimbushall · Nimbushall · 2596.00
- Convenience Store cash 3 · Petra Horvat Nimbushall · Nimbushall · 2620.00
- Convenience Store cash 4 · Nolan Silva Nimbushall · Nimbushall · 2644.00

### Crew · Paris

Table `b0890_crew`.

- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Convenience Store crew 1 · Elena Horvat Nimbushall · Nimbushall · 2583.00
- Convenience Store crew 2 · Jonas Silva Nimbushall · Nimbushall · 2607.00
- Convenience Store crew 3 · Ines Horvat Nimbushall · Nimbushall · 2631.00
- Convenience Store crew 4 · Hugo Silva Nimbushall · Nimbushall · 2655.00

### Suppliers · Convenience Store

Table `b0890_supply`.

- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)

Sample rows already loaded:

- Convenience Store supply 1 · Greta Horvat Nimbushall · Nimbushall · 2594.00
- Convenience Store supply 2 · Luca Silva Nimbushall · Nimbushall · 2618.00
- Convenience Store supply 3 · Freya Horvat Nimbushall · Nimbushall · 2642.00
- Convenience Store supply 4 · Mateo Silva Nimbushall · Nimbushall · 2666.00

### Diary · Nimbushall

Table `b0890_diary`.

- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Convenience Store diary 1 · Clara Horvat Nimbushall · Nimbushall · 2605.00
- Convenience Store diary 2 · Soren Silva Nimbushall · Nimbushall · 2629.00
- Convenience Store diary 3 · Petra Horvat Nimbushall · Nimbushall · 2653.00
- Convenience Store diary 4 · Nolan Silva Nimbushall · Nimbushall · 2677.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Nimbushall Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Nimbushall | manager@convenience-store-ops.test | password | Money, crew, and suppliers |
| Jonas Silva Nimbushall | staff@convenience-store-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Convenience Store**. The first sample already there is “Convenience Store record 1 · Elena Horvat Nimbushall · Nimbushall”.
3. The lead checks **Money · Nimbushall** and marks what was paid.
4. Crew changes go on **Crew · Paris**. Supplier changes go on **Suppliers · Convenience Store**.
5. The day closes with a line on **Diary · Nimbushall**.
6. Settings is where the owner changes the logo, the France tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Nimbushall.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Nimbushall uses it for the desk assistant: draft a reply, summarize **Diary · Nimbushall**, or turn a local business note into a customer message in the language of France.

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

Nimbushall uses it when a EUR document has to print in the script Paris actually uses. An invoice prefix `NIMB-0890`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Convenience Store stay readable in the local script. A post, a knowledge article, or a record title from **Convenience Store** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Nimbushall in Paris
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for France and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

