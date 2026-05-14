@extends('layouts.master')

@section('title', 'Properties')
@section('meta_description', 'Search real estate listings with map filters, compare properties, and discover new homes.')

@section('content')
    <div class="hero-panel p-4 p-lg-5 mb-4 mb-lg-5">
        <div class="row align-items-end g-4">
            <div class="col-lg-8">
                <span class="badge badge-soft-gold rounded-pill mb-3">Live listings</span>
                <h1 class="display-5 fw-semibold mb-3">Find the right property without the noise.</h1>
                <p class="lead mb-0 opacity-75">
                    Search by price, type, amenities, and location. Draw on the map, compare up to four homes, and jump straight into a mortgage estimate.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="d-flex flex-wrap gap-3 justify-content-lg-end">
                    <div class="hero-stat glass-card p-3">
                        <div class="small-cap text-muted">Listings</div>
                        <div class="h3 mb-0">{{ $properties->count() }}</div>
                    </div>
                    <div class="hero-stat glass-card p-3">
                        <div class="small-cap text-muted">Ready to compare</div>
                        <div class="h3 mb-0">4 max</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-card p-4 mb-4">
        <form id="propertyFilters" class="row g-3 align-items-end">
            {{ csrf_field() }}
            <div class="col-12 col-lg-4">
                <label class="form-label">Search</label>
                <input type="text" class="form-control" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Villa, penthouse, Maadi, rooftop...">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label">Min price</label>
                <input type="number" class="form-control" name="price_min" value="{{ $filters['price_min'] ?? '' }}" min="0">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label">Max price</label>
                <input type="number" class="form-control" name="price_max" value="{{ $filters['price_max'] ?? '' }}" min="0">
            </div>
            <div class="col-12 col-lg-2">
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="">Any</option>
                    @foreach(['apartment', 'villa', 'townhouse', 'penthouse', 'office', 'commercial'] as $type)
                        <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-2">
                <label class="form-label">Max radius km</label>
                <input type="number" class="form-control" name="radius_km" value="{{ $filters['radius_km'] ?? '' }}" min="0" step="0.5">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label">Min area</label>
                <input type="number" class="form-control" name="area_min" value="{{ $filters['area_min'] ?? '' }}" min="0">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label">Max area</label>
                <input type="number" class="form-control" name="area_max" value="{{ $filters['area_max'] ?? '' }}" min="0">
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label">Amenities</label>
                <select name="amenities[]" class="form-select" multiple>
                    @foreach(['pool', 'parking', 'gym', 'garden', 'security', 'elevator', 'balcony', 'smart home'] as $amenity)
                        <option value="{{ $amenity }}" @selected(in_array($amenity, (array)($filters['amenities'] ?? []), true))>{{ ucfirst($amenity) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label">Polygon data</label>
                <input type="hidden" id="polygonGeojsonField" name="polygon_geojson" value="{{ $filters['polygon_geojson'] ?? '' }}">
                <div class="form-control bg-light text-muted small">
                    Draw a polygon on the map to refine the search.
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label">Center latitude</label>
                <input type="number" class="form-control" name="radius_lat" value="{{ $filters['radius_lat'] ?? config('services.google.maps.default_lat') }}" step="0.000001">
            </div>
            <div class="col-12 col-lg-4">
                <label class="form-label">Center longitude</label>
                <input type="number" class="form-control" name="radius_lng" value="{{ $filters['radius_lng'] ?? config('services.google.maps.default_lng') }}" step="0.000001">
            </div>
            <div class="col-12 col-lg-4 d-flex gap-2">
                <button type="submit" class="btn btn-gold px-4">Filter</button>
                <a href="{{ route('properties.list') }}" class="btn btn-outline-secondary px-4">Reset</a>
            </div>
        </form>
    </div>

    <div class="section-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="h4 mb-1">Search map</h2>
                <p class="text-muted mb-0">Use Google Maps drawing tools to trace a polygon or center a radius search.</p>
            </div>
            <div class="text-muted small">Map API key: {{ filled(config('services.google.maps.key')) ? 'enabled' : 'not configured yet' }}</div>
        </div>
        <div id="property-map" class="search-map"></div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="h4 mb-1">Available properties</h2>
            <p class="text-muted mb-0">The results update as you change the filters.</p>
        </div>
        <a href="{{ route('mortgage.list') }}" class="btn btn-outline-primary">Mortgage calculator</a>
    </div>

    <div id="property-results">
        @include('properties.partials.cards', ['properties' => $properties])
    </div>
@endsection

@push('scripts')
@if(filled(config('services.google.maps.key')))
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps.key') }}&libraries=drawing,places&callback=initPropertyMap" async defer></script>
@endif
<script>
    (function () {
        const form = document.getElementById('propertyFilters');
        const results = document.getElementById('property-results');
        const polygonField = document.getElementById('polygonGeojsonField');
        let timer = null;

        const submitFilters = () => {
            const params = new URLSearchParams(new FormData(form));
            fetch(`{{ route('properties.list') }}?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            })
                .then((response) => response.json())
                .then((data) => {
                    results.innerHTML = data.html;
                });
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            submitFilters();
        });

        form.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(submitFilters, 300);
        });

        form.addEventListener('change', () => {
            clearTimeout(timer);
            timer = setTimeout(submitFilters, 150);
        });

        window.applyPolygonSelection = (points) => {
            const value = JSON.stringify({ points });
            polygonField.value = value;
            submitFilters();
        };

        window.initPropertyMap = function () {
            const mapKey = @json(config('services.google.maps.key'));
            if (! mapKey || ! document.getElementById('property-map') || ! window.google || ! window.google.maps) {
                return;
            }

            const defaultLat = Number(@json(config('services.google.maps.default_lat')));
            const defaultLng = Number(@json(config('services.google.maps.default_lng')));
            const map = new google.maps.Map(document.getElementById('property-map'), {
                center: { lat: defaultLat, lng: defaultLng },
                zoom: 11,
                mapTypeControl: false,
                streetViewControl: false,
            });

            const drawingManager = new google.maps.drawing.DrawingManager({
                drawingMode: null,
                drawingControl: true,
                drawingControlOptions: {
                    position: google.maps.ControlPosition.TOP_CENTER,
                    drawingModes: ['polygon', 'circle'],
                },
                polygonOptions: {
                    fillColor: '#c9a35f',
                    fillOpacity: 0.22,
                    strokeColor: '#c9a35f',
                    strokeWeight: 2,
                    clickable: false,
                    editable: true,
                    zIndex: 1,
                },
                circleOptions: {
                    fillColor: '#c9a35f',
                    fillOpacity: 0.2,
                    strokeColor: '#c9a35f',
                    strokeWeight: 2,
                    clickable: false,
                    editable: true,
                    zIndex: 1,
                },
            });

            drawingManager.setMap(map);
            let activeShape = null;

            google.maps.event.addListener(drawingManager, 'overlaycomplete', function (event) {
                if (activeShape) {
                    activeShape.setMap(null);
                }

                activeShape = event.overlay;

                if (event.type === 'polygon') {
                    const path = event.overlay.getPath().getArray().map((latLng) => ({
                        lat: latLng.lat(),
                        lng: latLng.lng(),
                    }));
                    window.applyPolygonSelection(path);
                }

                if (event.type === 'circle') {
                    const center = event.overlay.getCenter();
                    const radiusKm = (event.overlay.getRadius() / 1000).toFixed(1);
                    form.querySelector('[name="radius_lat"]').value = center.lat().toFixed(6);
                    form.querySelector('[name="radius_lng"]').value = center.lng().toFixed(6);
                    form.querySelector('[name="radius_km"]').value = radiusKm;
                    submitFilters();
                }
            });
        };
    })();
</script>
@endpush
