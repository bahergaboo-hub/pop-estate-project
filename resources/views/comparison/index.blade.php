@extends('layouts.master')

@section('title', 'Property Comparison')

@section('content')
    <div class="section-card p-4 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
            <div>
                <h1 class="h3 mb-2">Compare properties</h1>
                <p class="text-muted mb-0">Side-by-side comparison for up to {{ $maxProperties }} properties.</p>
            </div>
            <form action="{{ route('comparison.clear') }}" method="POST" class="mb-0">
                {{ csrf_field() }}
                @method('DELETE')
                <button class="btn btn-outline-danger">Clear comparison</button>
            </form>
        </div>
    </div>

    @if($properties->count())
        <div class="table-responsive compare-card p-3">
            <table class="table table-borderless table-compare align-middle mb-0">
                <thead>
                    <tr>
                        <th>Feature</th>
                        @foreach($properties as $property)
                            <th style="min-width: 240px;">
                                <div class="d-flex flex-column gap-2">
                                <img src="{{ $property->primaryImageUrl() ?: asset('images/property-placeholder.svg') }}" alt="{{ $property->title }}" class="w-100 rounded-4" style="height: 180px; object-fit: cover;">
                                    <div class="fw-semibold">{{ $property->title }}</div>
                                    <div class="text-muted small">${{ number_format((float) $property->price, 0) }}</div>
                                    <form action="{{ route('comparison.delete', $property) }}" method="POST" class="mb-0">
                                        {{ csrf_field() }}
                                        @method('DELETE')
                                        <button class="btn btn-outline-secondary btn-sm">Remove</button>
                                    </form>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <th>{{ $row['label'] }}</th>
                            @foreach($row['values'] as $value)
                                <td>{{ $value }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="section-card p-5 text-center">
            <h2 class="h4 mb-2">No properties selected</h2>
            <p class="text-muted mb-4">Use the Compare button on a property card to add up to four listings.</p>
            <a href="{{ route('properties.list') }}" class="btn btn-gold">Browse properties</a>
        </div>
    @endif
@endsection
