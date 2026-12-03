# Ridgetable

Equipment Maintenance Property at Ridgetable is how a Nairobi portfolio opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Ridgetable](docs/screenshots/dashboard.svg)

Equipment Maintenance Property is the real estate desk Ridgetable runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ridgetable
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIDG-0444`
- Three roles: owner, lead, and floor
- Sample rows that name Ridgetable and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 544 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ridgetable uses Equipment Maintenance Property to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIDG-0444`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ridgetable only.

## Books

### Equipment Maintenance Property

Table `b0444_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Price or rent** (`listing_price`, decimal)
- **Quantity** (`quantity_count`, int)
- **Balance** (`balance_due`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Equipment Maintenance Property record 1 · Amara Abebe Ridgetable · Ridgetable · 3676.00
- Equipment Maintenance Property record 2 · Chika Adebayo Ridgetable · Ridgetable · 3700.00
- Equipment Maintenance Property record 3 · Kwame Abebe Ridgetable · Ridgetable · 3724.00
- Equipment Maintenance Property record 4 · Amina Adebayo Ridgetable · Ridgetable · 3748.00

### Accounts · Equipment Maintenance Property

Table `b0444_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Account note** (`account_note`, text)
- **Owner** (`owner_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Equipment Maintenance Property party 1 · Jelani Abebe Ridgetable · Ridgetable · 3687.00
- Equipment Maintenance Property party 2 · Zuri Adebayo Ridgetable · Ridgetable · 3711.00
- Equipment Maintenance Property party 3 · Kofi Abebe Ridgetable · Ridgetable · 3735.00
- Equipment Maintenance Property party 4 · Ayo Adebayo Ridgetable · Ridgetable · 3759.00

### Money · Ridgetable

Table `b0444_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Tax** (`tax_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Equipment Maintenance Property cash 1 · Imani Abebe Ridgetable · Ridgetable · 3698.00
- Equipment Maintenance Property cash 2 · Thabo Adebayo Ridgetable · Ridgetable · 3722.00
- Equipment Maintenance Property cash 3 · Nia Abebe Ridgetable · Ridgetable · 3746.00
- Equipment Maintenance Property cash 4 · Sefu Adebayo Ridgetable · Ridgetable · 3770.00

### Crew · Nairobi

Table `b0444_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Equipment Maintenance Property crew 1 · Amara Abebe Ridgetable · Ridgetable · 3709.00
- Equipment Maintenance Property crew 2 · Chika Adebayo Ridgetable · Ridgetable · 3733.00
- Equipment Maintenance Property crew 3 · Kwame Abebe Ridgetable · Ridgetable · 3757.00
- Equipment Maintenance Property crew 4 · Amina Adebayo Ridgetable · Ridgetable · 3781.00

### Suppliers · Equipment Maintenance Property

Table `b0444_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Equipment Maintenance Property supply 1 · Jelani Abebe Ridgetable · Ridgetable · 3720.00
- Equipment Maintenance Property supply 2 · Zuri Adebayo Ridgetable · Ridgetable · 3744.00
- Equipment Maintenance Property supply 3 · Kofi Abebe Ridgetable · Ridgetable · 3768.00
- Equipment Maintenance Property supply 4 · Ayo Adebayo Ridgetable · Ridgetable · 3792.00

### Diary · Ridgetable

Table `b0444_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Equipment Maintenance Property diary 1 · Imani Abebe Ridgetable · Ridgetable · 3731.00
- Equipment Maintenance Property diary 2 · Thabo Adebayo Ridgetable · Ridgetable · 3755.00
- Equipment Maintenance Property diary 3 · Nia Abebe Ridgetable · Ridgetable · 3779.00
- Equipment Maintenance Property diary 4 · Sefu Adebayo Ridgetable · Ridgetable · 3803.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ridgetable Owner | admin@example.com | password | Every book, settings, and users |
| Amara Abebe Ridgetable | manager@equipment-maintenance-property.test | password | Money, crew, and suppliers |
| Chika Adebayo Ridgetable | staff@equipment-maintenance-property.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Equipment Maintenance Property**. The first sample already there is “Equipment Maintenance Property record 1 · Amara Abebe Ridgetable · Ridgetable”.
3. The lead checks **Money · Ridgetable** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Equipment Maintenance Property**.
5. The day closes with a line on **Diary · Ridgetable**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ridgetable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ridgetable uses it for the desk assistant: draft a reply, summarize **Diary · Ridgetable**, or turn a real estate note into a customer message in the language of Kenya.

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

Ridgetable uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `RIDG-0444`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Equipment Maintenance Property stay readable in the local script. A post, a knowledge article, or a record title from **Equipment Maintenance Property** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ridgetable in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

