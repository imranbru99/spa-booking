# Willowmill

Willowmill's Spa Booking is the hospitality record: a customer, a job, a price, and the person who did the work.

![Dashboard of Willowmill](docs/screenshots/dashboard.svg)

Spa Booking is the hospitality desk Willowmill runs in Dhaka, Bangladesh. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BDT. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Willowmill
- Admin at `/admin` with a dashboard that counts every book in BDT
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `WILL-0599`
- Three roles: owner, lead, and floor
- Sample rows that name Willowmill and are not the rows of another app
- Chat on the public site
- Bangladesh profile: BDT, VAT 15%, timezone Asia/Dhaka, locale bn_BD, address 699 Gulshan Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Willowmill uses Spa Booking to keep the day's work in Dhaka: the main record, the people who pay, the money in BDT, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `WILL-0599`

This copy is seeded for Bangladesh (BDT, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Willowmill only.

## Books

### Spa Booking

Table `b0599_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Reference** (`reference_code`, string)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Spa Booking record 1 · Amina Begum Willowmill · Willowmill · 1821.00
- Spa Booking record 2 · Yusuf Islam Willowmill · Willowmill · 1845.00
- Spa Booking record 3 · Noor Begum Willowmill · Willowmill · 1869.00
- Spa Booking record 4 · Farid Islam Willowmill · Willowmill · 1893.00

### Accounts · Spa Booking

Table `b0599_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Spa Booking party 1 · Hana Begum Willowmill · Willowmill · 1832.00
- Spa Booking party 2 · Imran Islam Willowmill · Willowmill · 1856.00
- Spa Booking party 3 · Sadia Begum Willowmill · Willowmill · 1880.00
- Spa Booking party 4 · Rahim Islam Willowmill · Willowmill · 1904.00

### Money · Willowmill

Table `b0599_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Spa Booking cash 1 · Lamia Begum Willowmill · Willowmill · 1843.00
- Spa Booking cash 2 · Kabir Islam Willowmill · Willowmill · 1867.00
- Spa Booking cash 3 · Nusrat Begum Willowmill · Willowmill · 1891.00
- Spa Booking cash 4 · Tariq Islam Willowmill · Willowmill · 1915.00

### Crew · Dhaka

Table `b0599_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Spa Booking crew 1 · Amina Begum Willowmill · Willowmill · 1854.00
- Spa Booking crew 2 · Yusuf Islam Willowmill · Willowmill · 1878.00
- Spa Booking crew 3 · Noor Begum Willowmill · Willowmill · 1902.00
- Spa Booking crew 4 · Farid Islam Willowmill · Willowmill · 1926.00

### Suppliers · Spa Booking

Table `b0599_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Spa Booking supply 1 · Hana Begum Willowmill · Willowmill · 1865.00
- Spa Booking supply 2 · Imran Islam Willowmill · Willowmill · 1889.00
- Spa Booking supply 3 · Sadia Begum Willowmill · Willowmill · 1913.00
- Spa Booking supply 4 · Rahim Islam Willowmill · Willowmill · 1937.00

### Diary · Willowmill

Table `b0599_diary`.

- **Entry** (`entry_title`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Spa Booking diary 1 · Lamia Begum Willowmill · Willowmill · 1876.00
- Spa Booking diary 2 · Kabir Islam Willowmill · Willowmill · 1900.00
- Spa Booking diary 3 · Nusrat Begum Willowmill · Willowmill · 1924.00
- Spa Booking diary 4 · Tariq Islam Willowmill · Willowmill · 1948.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Willowmill Owner | admin@example.com | password | Every book, settings, and users |
| Amina Begum Willowmill | manager@spa-booking.test | password | Money, crew, and suppliers |
| Yusuf Islam Willowmill | staff@spa-booking.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Spa Booking**. The first sample already there is “Spa Booking record 1 · Amina Begum Willowmill · Willowmill”.
3. The lead checks **Money · Willowmill** and marks what was paid.
4. Crew changes go on **Crew · Dhaka**. Supplier changes go on **Suppliers · Spa Booking**.
5. The day closes with a line on **Diary · Willowmill**.
6. Settings is where the owner changes the logo, the Bangladesh tax, or the BDT label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Willowmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Willowmill uses it for the desk assistant: draft a reply, summarize **Diary · Willowmill**, or turn a hospitality note into a customer message in the language of Bangladesh.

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

Willowmill uses it when a BDT document has to print in the script Dhaka actually uses. An invoice prefix `WILL-0599`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Spa Booking stay readable in the local script. A post, a knowledge article, or a record title from **Spa Booking** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Willowmill in Dhaka
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in BDT
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Bangladesh and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

