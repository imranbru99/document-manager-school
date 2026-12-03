# Stoneroom

In Penang, Stoneroom runs Document Manager School as the daily book of the campus, from the first quote to the paid invoice.

![Dashboard of Stoneroom](docs/screenshots/dashboard.svg)

Document Manager School is the education desk Stoneroom runs in Penang, Malaysia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MYR. Tax is seeded as SST at 8%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Stoneroom
- Admin at `/admin` with a dashboard that counts every book in MYR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `STON-0362`
- Three roles: owner, lead, and floor
- Sample rows that name Stoneroom and are not the rows of another app
- Chat on the public site
- Malaysia profile: MYR, SST 8%, timezone Asia/Kuala_Lumpur, locale en_MY, address 462 George Town
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Stoneroom uses Document Manager School to keep the day's work in Penang: the main record, the people who pay, the money in MYR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, SST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `STON-0362`

This copy is seeded for Malaysia (MYR, SST 8%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Stoneroom only.

## Books

### Document Manager School

Table `b0362_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Session date** (`session_on`, date)
- **Present** (`present_flag`, bool)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Document Manager School record 1 · Hana Nguyen Stoneroom · Stoneroom · 2118.00
- Document Manager School record 2 · Kenji Tran Stoneroom · Stoneroom · 2142.00
- Document Manager School record 3 · Mei Nguyen Stoneroom · Stoneroom · 2166.00
- Document Manager School record 4 · Sora Tran Stoneroom · Stoneroom · 2190.00

### Accounts · Document Manager School

Table `b0362_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Location** (`location_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Document Manager School party 1 · Minh Nguyen Stoneroom · Stoneroom · 2129.00
- Document Manager School party 2 · Aya Tran Stoneroom · Stoneroom · 2153.00
- Document Manager School party 3 · Wei Nguyen Stoneroom · Stoneroom · 2177.00
- Document Manager School party 4 · Haruto Tran Stoneroom · Stoneroom · 2201.00

### Money · Stoneroom

Table `b0362_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Document Manager School cash 1 · Linh Nguyen Stoneroom · Stoneroom · 2140.00
- Document Manager School cash 2 · Jiwoo Tran Stoneroom · Stoneroom · 2164.00
- Document Manager School cash 3 · An Nguyen Stoneroom · Stoneroom · 2188.00
- Document Manager School cash 4 · Riku Tran Stoneroom · Stoneroom · 2212.00

### Crew · Penang

Table `b0362_crew`.

- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Document Manager School crew 1 · Hana Nguyen Stoneroom · Stoneroom · 2151.00
- Document Manager School crew 2 · Kenji Tran Stoneroom · Stoneroom · 2175.00
- Document Manager School crew 3 · Mei Nguyen Stoneroom · Stoneroom · 2199.00
- Document Manager School crew 4 · Sora Tran Stoneroom · Stoneroom · 2223.00

### Suppliers · Document Manager School

Table `b0362_supply`.

- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)

Sample rows already loaded:

- Document Manager School supply 1 · Minh Nguyen Stoneroom · Stoneroom · 2162.00
- Document Manager School supply 2 · Aya Tran Stoneroom · Stoneroom · 2186.00
- Document Manager School supply 3 · Wei Nguyen Stoneroom · Stoneroom · 2210.00
- Document Manager School supply 4 · Haruto Tran Stoneroom · Stoneroom · 2234.00

### Diary · Stoneroom

Table `b0362_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Document Manager School diary 1 · Linh Nguyen Stoneroom · Stoneroom · 2173.00
- Document Manager School diary 2 · Jiwoo Tran Stoneroom · Stoneroom · 2197.00
- Document Manager School diary 3 · An Nguyen Stoneroom · Stoneroom · 2221.00
- Document Manager School diary 4 · Riku Tran Stoneroom · Stoneroom · 2245.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Stoneroom Owner | admin@example.com | password | Every book, settings, and users |
| Hana Nguyen Stoneroom | manager@document-manager-school.test | password | Money, crew, and suppliers |
| Kenji Tran Stoneroom | staff@document-manager-school.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Document Manager School**. The first sample already there is “Document Manager School record 1 · Hana Nguyen Stoneroom · Stoneroom”.
3. The lead checks **Money · Stoneroom** and marks what was paid.
4. Crew changes go on **Crew · Penang**. Supplier changes go on **Suppliers · Document Manager School**.
5. The day closes with a line on **Diary · Stoneroom**.
6. Settings is where the owner changes the logo, the Malaysia tax, or the MYR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Stoneroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Stoneroom uses it for the desk assistant: draft a reply, summarize **Diary · Stoneroom**, or turn a education note into a customer message in the language of Malaysia.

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

Stoneroom uses it when a MYR document has to print in the script Penang actually uses. An invoice prefix `STON-0362`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Document Manager School stay readable in the local script. A post, a knowledge article, or a record title from **Document Manager School** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Stoneroom in Penang
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in MYR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Malaysia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

