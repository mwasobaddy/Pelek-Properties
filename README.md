# Pelek Properties

A property website and management platform for a Nairobi real estate agency. The public side covers sales, rentals, commercial space and short stays; the admin side runs listings, bookings, tenants, contracts, maintenance, valuations and financial reporting.

The client domain is currently offline while its certificate is renewed. There is no public demo link in this README for that reason.

## What it does

**Public site**

- Property listings for sale, rent, commercial space and Airbnb-style short stays.
- Search and filters by location, type, price and bedrooms.
- Property detail pages with image galleries and enquiry actions.
- Booking requests for short stays.
- Valuation requests and a property management services page.
- Blog, about, contact, legal pages, WhatsApp contact and SEO metadata with structured data.

**Admin**

- Dashboard and occupancy analytics.
- Property CRUD with ordered image galleries, featured images and commercial fields.
- Booking and viewing appointment management.
- Tenant records, management contracts and maintenance records.
- Financial records and reports.
- Valuation requests, market analysis and valuation reports.
- Blog management, users, roles and permissions, and audit logs.

## Stack

- Laravel 12, PHP 8.2, MySQL
- Livewire 3 with Volt and Flux UI
- Tailwind CSS 4 and Vite
- `spatie/laravel-permission`
- SweetAlert2
- Pest

## A decision worth explaining: one property model, specialised services

Sale, rental, commercial and short-stay listings share one `properties` table with a `listing_type` and the fields each type needs, rather than four parallel listing tables. Search, analytics, SEO and image handling sit in service classes (`PropertySearchService`, `AnalyticsService`, `SEOService`, and so on).

That keeps one search index and one admin screen for every listing, while the type-specific rules stay in dedicated services instead of spreading through controllers. The cost is a wide table, which is acceptable at this scale and much easier to query than four unions.

## Getting started

Requirements: PHP 8.2, Composer, Node 20 or newer, and MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
composer run dev
```

Set `APP_URL`, the `DB_*` values, mail settings and any WhatsApp or maps credentials in `.env`. Seed data creates the roles and an initial admin account; change the seeded password before exposing the site.

## Tests

```bash
composer test
```

The suite currently covers authentication, profile and password settings, and the dashboard. Property search, bookings, valuations and financial reporting are not yet covered. That is the main testing gap in the project.

## Limitations

- The client domain is offline, so there is no live demo.
- Test coverage is thin outside auth and settings.
- The public site and the admin application share one codebase and one deployment.
- Some market analysis screens are marked as coming soon.
- Content and property data belong to the client.

## Author

Kelvin Mwangi Wanjohi, Nairobi, Kenya.

- Email: kelvinramsiel@gmail.com
- LinkedIn: [linkedin.com/in/kelvin-mwangi-wanjohi](https://www.linkedin.com/in/kelvin-mwangi-wanjohi)
- GitHub: [github.com/mwasobaddy](https://github.com/mwasobaddy)
