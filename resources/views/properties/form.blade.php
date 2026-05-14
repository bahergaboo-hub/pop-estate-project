@extends('layouts.master')

@section('title', $property->exists ? 'Edit Property' : 'Create Property')

@section('content')
    <div class="section-card p-4 p-lg-5">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
            <div>
                <h1 class="h3 mb-2">{{ $property->exists ? 'Edit Property' : 'Create Property' }}</h1>
                <p class="text-muted mb-0">Use this form for agent submissions and admin approval workflows.</p>
            </div>
            <a href="{{ route('properties.list') }}" class="btn btn-outline-secondary align-self-start">Back to listings</a>
        </div>

        <form action="{{ route('properties.save', $property->exists ? $property : null) }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="row g-3">
                <div class="col-lg-8">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $property->title) }}" required>
                </div>
                <div class="col-lg-4">
                    <label class="form-label">Type</label>
                    <select name="property_type" class="form-select" required>
                        @foreach(['apartment', 'villa', 'townhouse', 'penthouse', 'office', 'commercial'] as $type)
                            <option value="{{ $type }}" @selected(old('property_type', $property->property_type) === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="5">{{ old('description', $property->description) }}</textarea>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', $property->price) }}" required>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Bedrooms</label>
                    <input type="number" name="bedrooms" class="form-control" value="{{ old('bedrooms', $property->bedrooms) }}">
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Bathrooms</label>
                    <input type="number" step="0.1" name="bathrooms" class="form-control" value="{{ old('bathrooms', $property->bathrooms) }}">
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Area (sqft)</label>
                    <input type="number" name="area_sqft" class="form-control" value="{{ old('area_sqft', $property->area_sqft) }}">
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address', $property->address) }}" required>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city" class="form-control" value="{{ old('city', $property->city) }}">
                </div>
                <div class="col-lg-3">
                    <label class="form-label">State</label>
                    <input type="text" name="state" class="form-control" value="{{ old('state', $property->state) }}">
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Postal code</label>
                    <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', $property->postal_code) }}">
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Country</label>
                    <input type="text" name="country" class="form-control" value="{{ old('country', $property->country) }}">
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Latitude</label>
                    <input type="number" step="0.0000001" name="latitude" class="form-control" value="{{ old('latitude', $property->latitude) }}">
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Longitude</label>
                    <input type="number" step="0.0000001" name="longitude" class="form-control" value="{{ old('longitude', $property->longitude) }}">
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Virtual tour URL</label>
                    <input type="url" name="virtual_tour_url" class="form-control" value="{{ old('virtual_tour_url', $property->virtual_tour_url) }}">
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Floor plan URL</label>
                    <input type="url" name="floor_plan_url" class="form-control" value="{{ old('floor_plan_url', $property->floor_plan_url) }}">
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Amenities</label>
                    <select name="amenities[]" class="form-select" multiple>
                        @php($selectedAmenities = old('amenities', $property->amenities ?? []))
                        @foreach(['pool', 'parking', 'gym', 'garden', 'security', 'elevator', 'balcony', 'smart home'] as $amenity)
                            <option value="{{ $amenity }}" @selected(in_array($amenity, (array) $selectedAmenities, true))>{{ ucfirst($amenity) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Featured</label>
                    <select name="featured" class="form-select">
                        <option value="0" @selected(! old('featured', $property->featured))>No</option>
                        <option value="1" @selected((bool) old('featured', $property->featured))>Yes</option>
                    </select>
                </div>
                <div class="col-lg-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        @foreach([\App\Models\Property::STATUS_DRAFT, \App\Models\Property::STATUS_PENDING, \App\Models\Property::STATUS_APPROVED, \App\Models\Property::STATUS_REJECTED] as $status)
                            <option value="{{ $status }}" @selected(old('status', $property->status ?? \App\Models\Property::STATUS_PENDING) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Gallery images</label>
                    <input type="file" name="gallery_images[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp">
                </div>
                <div class="col-lg-6">
                    <label class="form-label">Floor plan files</label>
                    <input type="file" name="floor_plan_files[]" class="form-control" multiple accept="image/jpeg,image/png,image/webp,application/pdf">
                </div>
                <div class="col-12">
                    <label class="form-label">Rejection note</label>
                    <textarea name="rejection_note" class="form-control" rows="3">{{ old('rejection_note', $property->rejection_note) }}</textarea>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn btn-gold">Save property</button>
                <a href="{{ route('properties.list', $property->exists ? $property : null) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
