<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Services\PropertySearchService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web')->except(['list', 'show']);
    }

    public function list(Request $request, ?Property $property = null, ?PropertySearchService $searchService = null)
    {
        if ($property) {
            return view('properties.show', [
                'property' => $property->load(['submittedBy', 'approvedBy', 'media']),
            ]);
        }

        $searchService ??= app(PropertySearchService::class);
        $properties = $searchService->search($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('properties.partials.cards', [
                    'properties' => $properties,
                ])->render(),
                'count' => $properties->count(),
            ]);
        }

        return view('properties.index', [
            'properties' => $properties,
            'filters' => $request->all(),
        ]);
    }

    public function edit(?Property $property = null)
    {
        $property ??= new Property;

        if ($property->exists) {
            $this->ensureCanManageProperties();
        }

        return view('properties.form', [
            'property' => $property,
        ]);
    }

    public function save(Request $request, ?Property $property = null)
    {
        $this->ensureCanManageProperties();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'property_type' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in([
                Property::STATUS_DRAFT,
                Property::STATUS_PENDING,
                Property::STATUS_APPROVED,
                Property::STATUS_REJECTED,
            ])],
            'price' => ['required', 'numeric', 'min:0'],
            'bedrooms' => ['nullable', 'integer', 'min:0'],
            'bathrooms' => ['nullable', 'numeric', 'min:0'],
            'area_sqft' => ['nullable', 'integer', 'min:0'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['nullable', 'string', 'max:100'],
            'virtual_tour_url' => ['nullable', 'url', 'max:255'],
            'floor_plan_url' => ['nullable', 'url', 'max:255'],
            'featured' => ['nullable', 'boolean'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'floor_plan_files' => ['nullable', 'array'],
            'floor_plan_files.*' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,application/pdf', 'max:5120'],
            'rejection_note' => ['nullable', 'string'],
        ]);

        $property ??= new Property;

        $property->fill([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'property_type' => $validated['property_type'],
            'status' => $validated['status'],
            'price' => $validated['price'],
            'bedrooms' => $validated['bedrooms'] ?? null,
            'bathrooms' => $validated['bathrooms'] ?? null,
            'area_sqft' => $validated['area_sqft'] ?? null,
            'address' => $validated['address'],
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
            'country' => $validated['country'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'amenities' => $validated['amenities'] ?? [],
            'virtual_tour_url' => $validated['virtual_tour_url'] ?? null,
            'floor_plan_url' => $validated['floor_plan_url'] ?? null,
            'featured' => $request->boolean('featured'),
            'rejection_note' => $validated['rejection_note'] ?? null,
            'submitted_by_id' => $request->user()->id,
        ]);

        if ($property->status === Property::STATUS_APPROVED) {
            $property->approved_by_id = $request->user()->id;
            $property->approved_at = now();
            $property->rejected_at = null;
        } elseif ($property->status === Property::STATUS_REJECTED) {
            $property->approved_by_id = null;
            $property->approved_at = null;
            $property->rejected_at = now();
        } else {
            $property->approved_at = null;
            $property->rejected_at = null;
        }

        $property->save();

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $property->addMedia($image)->toMediaCollection('gallery');
            }
        }

        if ($request->hasFile('floor_plan_files')) {
            foreach ($request->file('floor_plan_files') as $file) {
                $property->addMedia($file)->toMediaCollection('floor-plans');
            }
        }

        return redirect()->route('properties.list', $property)
            ->with('success', 'Property saved successfully.');
    }

    public function delete(Property $property)
    {
        $this->ensureCanManageProperties();

        $property->delete();

        return redirect()->route('properties.list')
            ->with('success', 'Property deleted successfully.');
    }

    protected function ensureCanManageProperties(): void
    {
        if (! auth()->check() || ! auth()->user()->hasPermissionTo('manage properties')) {
            abort(403);
        }
    }
}
