@extends('layouts.master')

@section('title', $property->seoTitle())
@section('meta_description', $property->seoDescription())

@push('meta')
    @php
        $canonicalUrl = route('properties.list', $property);
        $primaryImage = $property->primaryImageUrl();
        $openGraphImage = $primaryImage
            ? (\Illuminate\Support\Str::startsWith($primaryImage, ['http://', 'https://']) ? $primaryImage : url($primaryImage))
            : asset('images/property-placeholder.svg');
    @endphp
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="product">
    <meta property="og:title" content="{{ $property->seoTitle() }}">
    <meta property="og:description" content="{{ $property->seoDescription() }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $openGraphImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json">@json($property->structuredData($canonicalUrl, $openGraphImage))</script>
@endpush

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="section-card overflow-hidden mb-4">
                @php($heroImage = $property->primaryImageUrl() ?: asset('images/property-placeholder.svg'))
                <img src="{{ $heroImage }}" class="w-100" style="max-height: 420px; object-fit: cover;" alt="{{ $property->title }}">
                <div class="p-4 p-lg-5">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge badge-soft-gold rounded-pill">{{ ucfirst($property->property_type) }}</span>
                        <span class="badge text-bg-light">{{ ucfirst($property->status) }}</span>
                        @if($property->featured)
                            <span class="badge bg-warning text-dark">Featured</span>
                        @endif
                    </div>
                    <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
                        <div>
                            <h1 class="display-6 fw-semibold mb-2">{{ $property->title }}</h1>
                            <p class="lead text-muted mb-0">{{ $property->address }}{{ $property->city ? ', ' . $property->city : '' }}{{ $property->state ? ', ' . $property->state : '' }}</p>
                        </div>
                        <div class="text-lg-end">
                            <div class="small-cap text-muted">Price</div>
                            <div class="display-6 text-ink mb-0">${{ number_format((float) $property->price, 0) }}</div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <form action="{{ route('comparison.edit', $property) }}" method="POST" class="mb-0">
                            {{ csrf_field() }}
                            <button type="submit" class="btn btn-gold">Add to compare</button>
                        </form>
                        <a href="{{ route('mortgage.list', $property) }}" class="btn btn-outline-primary">Mortgage calculator</a>
                        @can('manage properties')
                            <a href="{{ route('properties.edit', $property) }}" class="btn btn-outline-secondary">Edit listing</a>
                            <form action="{{ route('properties.delete', $property) }}" method="POST" class="mb-0">
                                {{ csrf_field() }}
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">Delete listing</button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="section-card p-4 mb-4">
                <h2 class="h4 mb-3">Description</h2>
                <p class="text-muted mb-0">{{ $property->description }}</p>
            </div>

            <div class="section-card p-4 mb-4">
                <h2 class="h4 mb-3">Gallery</h2>
                <div class="row g-3">
                    @forelse($property->galleryMedia() as $media)
                        <div class="col-6 col-md-4">
                            <a href="{{ $media->getUrl() }}" target="_blank" class="d-block overflow-hidden rounded-4">
                                <img src="{{ $media->getAvailableUrl(['preview', 'thumb']) }}" class="w-100" style="height: 180px; object-fit: cover;" alt="{{ $property->title }}">
                            </a>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted mb-0">No gallery images uploaded yet.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="section-card p-4 mb-4">
                <h2 class="h4 mb-3">Floor plan</h2>
                @if($property->floorPlanImageUrl())
                    <a href="{{ $property->floorPlanImageUrl() }}" target="_blank" class="btn btn-outline-primary">Open floor plan</a>
                @else
                    <p class="text-muted mb-0">No floor plan available yet.</p>
                @endif
            </div>

            <div class="section-card p-4 mb-4">
                <h2 class="h4 mb-3">Virtual tour</h2>
                @if($property->virtual_tour_url)
                    <div class="ratio ratio-16x9">
                        <iframe src="{{ $property->virtual_tour_url }}" allowfullscreen loading="lazy"></iframe>
                    </div>
                @else
                    <p class="text-muted mb-0">Virtual tour embed not configured for this listing.</p>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="section-card p-4 mb-4">
                <h2 class="h5 mb-3">Quick facts</h2>
                <div class="d-grid gap-3">
                    <div>
                        <div class="small-cap text-muted">Bedrooms</div>
                        <div class="fw-semibold">{{ $property->bedrooms ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <div class="small-cap text-muted">Bathrooms</div>
                        <div class="fw-semibold">{{ $property->bathrooms ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <div class="small-cap text-muted">Area</div>
                        <div class="fw-semibold">{{ $property->area_sqft ? number_format($property->area_sqft) . ' sqft' : 'N/A' }}</div>
                    </div>
                    <div>
                        <div class="small-cap text-muted">Posted by</div>
                        <div class="fw-semibold">{{ $property->submittedBy?->name ?? 'Agency staff' }}</div>
                    </div>
                </div>
            </div>

            <div class="section-card p-4 mb-4">
                <h2 class="h5 mb-3">Amenities</h2>
                <div class="d-flex flex-wrap gap-2">
                    @forelse($property->amenities ?? [] as $amenity)
                        <span class="badge text-bg-light">{{ ucfirst($amenity) }}</span>
                    @empty
                        <span class="text-muted">No amenities listed.</span>
                    @endforelse
                </div>
            </div>

            <div class="section-card p-4 mb-4">
                <h2 class="h5 mb-3">Contact agent</h2>
                <form action="{{ route('leads.save', $property) }}" method="POST">
                    {{ csrf_field() }}
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="buyer_name" class="form-control" value="{{ auth()->user()->name ?? old('buyer_name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="buyer_email" class="form-control" value="{{ auth()->user()->email ?? old('buyer_email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="buyer_phone" class="form-control" value="{{ old('buyer_phone') }}">
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">Budget min</label>
                            <input type="number" name="budget_min" class="form-control" value="{{ old('budget_min') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Budget max</label>
                            <input type="number" name="budget_max" class="form-control" value="{{ old('budget_max') }}">
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="4" placeholder="What matters most to you?">{{ old('notes') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-gold w-100">Send inquiry</button>
                </form>
            </div>
        </div>
    </div>
@endsection
