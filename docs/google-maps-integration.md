# Google Maps Integration Guide

## Environment Setup

Set these values in `.env`:

```env
GOOGLE_MAPS_API_KEY=your_key_here
GOOGLE_MAPS_DEFAULT_LAT=30.0444
GOOGLE_MAPS_DEFAULT_LNG=31.2357
```

The defaults come from `config/services.php` and center the demo map on Cairo.

## Required APIs

- Google Maps JavaScript API
- Drawing Library for polygon drawing

## Frontend Flow

1. Load the Google Maps script with a callback named `initPropertyMap`.
2. Render the map and attach a drawing manager or polygon tool.
3. Convert the drawn polygon into JSON and place it in the hidden `polygon_geojson` field.
4. Submit the filter form without reloading the page when possible.
5. Update the results list from the JSON response returned by `PropertyController::list()`.

## Backend Flow

- `PropertySearchService` normalizes the polygon, radius, and text filters.
- A bounding-box query runs first so the database can narrow the result set early.
- `GeoSearchService` then performs exact polygon or radius filtering in PHP.
- Approved listings only are returned to the buyer-facing search page.

## Query Parameters

- `q` or `search` for text search
- `type` for property type
- `price_min` and `price_max`
- `area_min` and `area_max`
- `amenities` or `amenity`
- `polygon_geojson`
- `radius_lat`, `radius_lng`, and `radius_km`

## Practical Notes

- Keep the API key restricted by HTTP referrer.
- Use the same map endpoint for both search and property detail pages when reusing the embed.
- If the polygon is empty, fall back to the normal filter form and text search.

