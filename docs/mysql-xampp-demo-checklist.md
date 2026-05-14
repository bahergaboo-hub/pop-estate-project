# MySQL XAMPP Demo Checklist

Use this checklist after creating `propestate_db` in phpMyAdmin.

Note: this machine reported `10.4.32-MariaDB` from XAMPP, not Oracle MySQL 8.0. The app works with this setup, but MariaDB displays Laravel `json` columns as `longtext`. That is normal for MariaDB.

## XAMPP `.env`

```env
APP_NAME=PropEstate
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=propestate_db
DB_USERNAME=root
DB_PASSWORD=

CACHE_STORE=database
QUEUE_CONNECTION=database

GOOGLE_MAPS_DEFAULT_LAT=30.3121
GOOGLE_MAPS_DEFAULT_LNG=31.7511
```

Use `CACHE_STORE=redis` only if Redis is installed and running. Standard XAMPP usually does not start Redis by default.

## phpMyAdmin Setup

1. Confirm the database exists: `propestate_db`.
2. Confirm collation is `utf8mb4_unicode_ci`.
3. Confirm the app is using MySQL, not SQLite, with `php artisan about`.
4. Run `php artisan config:clear`.
5. Run `php artisan migrate:fresh --seed`.
6. Run `php artisan storage:link`.
7. Start the queue during the demo: `php artisan queue:listen --tries=1 --timeout=0`.

## Manual Index SQL

The migrations already create the normal indexes and the full-text index. If phpMyAdmin shows a missing index after migration, these are the manual equivalents:

```sql
ALTER TABLE properties
    ADD FULLTEXT properties_searchable_text_fulltext (searchable_text);

CREATE INDEX properties_lat_lng_index
    ON properties (latitude, longitude);

CREATE INDEX properties_status_featured_approved_index
    ON properties (status, featured, approved_at);

CREATE INDEX properties_price_index
    ON properties (price);

CREATE INDEX properties_area_sqft_index
    ON properties (area_sqft);

CREATE INDEX properties_property_type_index
    ON properties (property_type);
```

## Optional Spatial Index

The current app uses decimal latitude/longitude plus an indexed bounding-box query, then validates exact distance in PHP with Haversine. That is the safest demo path.

If you later add Oracle MySQL 8 spatial queries, use a real `POINT` column with SRID `4326`:

```sql
ALTER TABLE properties
    ADD COLUMN location POINT SRID 4326 NULL;

UPDATE properties
SET location = ST_SRID(POINT(longitude, latitude), 4326)
WHERE latitude IS NOT NULL
  AND longitude IS NOT NULL;

DELETE FROM properties
WHERE location IS NULL;

ALTER TABLE properties
    MODIFY location POINT NOT NULL SRID 4326;

CREATE SPATIAL INDEX properties_location_spatial
    ON properties (location);
```

Only run the optional spatial commands if every listing has coordinates and the server is Oracle MySQL 8.x. Keep the current decimal latitude/longitude indexes for XAMPP MariaDB.

## Brand Consistency

This repository is branded as `PropEstate`. I did not find integrated `Offside` project or `Gents` brand logic in the codebase. If those names appear in slides, demo video, seeded records, or `.env`, update them before presenting.

Check these places:

- `.env`: `APP_NAME=PropEstate`
- `README.md`
- `database/seeders/DatabaseSeeder.php`
- Filament dashboard labels
- Browser title and navbar

## Demo Verification

After migration, verify:

```bash
php artisan migrate:fresh --seed
php artisan test
php artisan about
```

Then open:

- Buyer listings: `http://127.0.0.1:8000`
- Comparison: `http://127.0.0.1:8000/compare`
- Mortgage: `http://127.0.0.1:8000/mortgage`
- Admin: `http://127.0.0.1:8000/admin`
