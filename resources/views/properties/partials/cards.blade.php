<div class="row g-4">
    @forelse($properties as $property)
        <div class="col-12 col-md-6 col-xl-4">
            <div class="property-card h-100 overflow-hidden position-relative">
                <a
                    href="{{ route('properties.list', $property) }}"
                    class="stretched-link"
                    aria-label="View {{ $property->title }}"
                ></a>
                <img
                    src="{{ $property->primaryImageUrl() ?: asset('images/property-placeholder.svg') }}"
                    class="w-100 property-thumb"
                    alt="{{ $property->title }}"
                >
                <div class="p-4 d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <span class="badge badge-soft-gold rounded-pill mb-2">{{ ucfirst($property->property_type) }}</span>
                            <h3 class="h5 mb-1 text-ink">{{ $property->title }}</h3>
                            <p class="mb-0 text-muted small">{{ $property->city ?? 'Prime location' }}{{ $property->state ? ', ' . $property->state : '' }}</p>
                        </div>
                        @if($property->featured)
                            <span class="badge bg-warning text-dark">Featured</span>
                        @endif
                    </div>

                    <p class="text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($property->description, 120) }}</p>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @if($property->bedrooms)
                            <span class="badge text-bg-light">{{ $property->bedrooms }} Beds</span>
                        @endif
                        @if($property->bathrooms)
                            <span class="badge text-bg-light">{{ $property->bathrooms }} Baths</span>
                        @endif
                        @if($property->area_sqft)
                            <span class="badge text-bg-light">{{ number_format($property->area_sqft) }} sqft</span>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <div>
                            <div class="small-cap text-muted">Starting at</div>
                            <div class="h4 mb-0 text-ink">${{ number_format((float) $property->price, 0) }}</div>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-2 position-relative z-1">
                            <a href="{{ route('properties.list', $property) }}" class="btn btn-outline-primary btn-sm">View</a>
                            <form action="{{ route('comparison.edit', $property) }}" method="POST" class="mb-0">
                                {{ csrf_field() }}
                                <button type="submit" class="btn btn-gold btn-sm">Compare</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="section-card p-5 text-center">
                <h3 class="h5 mb-2">No matching properties found</h3>
                <p class="text-muted mb-0">Try widening your budget, changing the property type, or clearing the map filters.</p>
            </div>
        </div>
    @endforelse
</div>
