# Prop Estate

Laravel 12 real-estate platform for property listings, buyer search, agent lead management, mortgage analysis, and admin approval workflows.

## Core Features

- Property listings with image galleries, floor plans, and virtual tour embeds
- Advanced search with text, price, area, amenities, polygon drawing, and radius filters
- Buyer comparison tool for up to 4 properties
- Mortgage and ROI calculators with amortization schedules
- Lead CRM with follow-up tasks and pipeline stages
- Admin approval workflow powered by Filament
- Admin property forms with gallery image and floor plan uploads
- Redis-compatible cached property search, invalidated when listings are approved or changed
- Queued lead notifications for assigned agents
- Spatie permission and media library integration

## Tech Stack

- Laravel 12.56.0
- PHP 8.2.12
- MySQL for production
- Bootstrap via CDN/local assets
- Custom auth using `Auth::attempt()`
- Spatie Laravel Permission
- Spatie Media Library
- Filament admin panel

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan test
```

For the demo reset, the fastest path is:

```bash
php artisan migrate:fresh --seed
composer run dev
```

Demo accounts created by the seeder:

- Admin: `admin@propestate.test` / `password`
- Agent: `agent@propestate.test` / `password`
- Buyer: `test@example.com` / `password`

## Important Routes

- Public listings: `/`
- Login: `/login`
- Register: `/register`
- Password change: `/password/change`
- Comparison: `/compare`
- Mortgage calculator: `/mortgage`
- Leads CRM: `/leads`
- Admin panel: `/admin`

## Documentation

- [ER diagram](docs/er-diagram.md)
- [MySQL XAMPP demo checklist](docs/mysql-xampp-demo-checklist.md)
- [Google Maps integration guide](docs/google-maps-integration.md)
- [Search index schema](docs/search-index-schema.md)
- [Buyer guide](docs/user-guides/buyer-guide.md)
- [Agent guide](docs/user-guides/agent-guide.md)
- [Admin guide](docs/user-guides/admin-guide.md)
- [SEO considerations](docs/seo-considerations.md)

## Notes

- The testing environment uses SQLite in memory.
- The MySQL full-text search index is added conditionally for MySQL and MariaDB.
- Set `CACHE_STORE=redis` to use Redis-backed property listing cache tags in production.
- The query scopes avoid raw SQL and include Mongo-aware branches for text and amenities filters if a MongoDB Eloquent driver is configured.
- Run `php artisan queue:listen --tries=1 --timeout=0` during the demo if you want assigned-lead emails to process immediately.
- Property image uploads are validated as images and limited to 5 MB per file.
- If the app looks empty during demo prep, run `php artisan migrate:fresh --seed` again to rebuild the sample data.
