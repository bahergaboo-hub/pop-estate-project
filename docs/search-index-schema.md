# Search Index Schema

## Primary Search Field

The project uses a materialized search field on `properties`:

- `searchable_text` stores a squished, concatenated text blob built from listing attributes
- `search_indexed_at` records when the search payload was refreshed

## Fields Included In `searchable_text`

- `title`
- `description`
- `property_type`
- `address`
- `city`
- `state`
- `postal_code`
- `country`
- `amenities`
- `price`
- `bedrooms`
- `bathrooms`
- `area_sqft`

## Indexing Strategy

- On MySQL and MariaDB, the app uses `whereFullText('searchable_text', $term)`.
- A driver-aware migration adds a `FULLTEXT` index named `properties_searchable_text_fulltext`.
- On other database engines, the code falls back to `LIKE` filters.

## Refresh Path

- `PropertyObserver` regenerates `searchable_text` after saves.
- `UpdatePropertySearchIndex` keeps the field in sync when an approval event is handled.
- `PropertySearchService` caches result sets and invalidates them when listings change.

## Exact Filters Still Applied

- `price_min` / `price_max`
- `area_min` / `area_max`
- `type`
- `amenities`
- polygon filters
- radius filters

The text index narrows the candidate set, while the geo service performs the final exact check.

