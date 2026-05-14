<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use MongoDB\BSON\Regex;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Property extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'submitted_by_id',
        'approved_by_id',
        'title',
        'slug',
        'description',
        'property_type',
        'status',
        'price',
        'bedrooms',
        'bathrooms',
        'area_sqft',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'latitude',
        'longitude',
        'amenities',
        'virtual_tour_url',
        'floor_plan_url',
        'featured',
        'listed_at',
        'approved_at',
        'rejected_at',
        'rejection_note',
        'searchable_text',
        'search_indexed_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'bedrooms' => 'integer',
            'bathrooms' => 'decimal:1',
            'area_sqft' => 'integer',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'amenities' => 'array',
            'featured' => 'boolean',
            'listed_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
            'search_indexed_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_id');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_id');
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('gallery')
            ->useDisk(config('media-library.disk_name', 'public'));

        $this->addMediaCollection('floor-plans')
            ->useDisk(config('media-library.disk_name', 'public'));
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        if (! $this->supportsImageConversions()) {
            return;
        }

        $this->addMediaConversion('thumb')
            ->width(480)
            ->height(320)
            ->sharpen(10);

        $this->addMediaConversion('preview')
            ->width(1280)
            ->height(900)
            ->sharpen(10);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeType(Builder $query, ?string $type): Builder
    {
        return filled($type) ? $query->where('property_type', $type) : $query;
    }

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $this->scopeType($query, $type);
    }

    public function scopePriceBetween(Builder $query, $min = null, $max = null): Builder
    {
        return $query
            ->when(filled($min), fn (Builder $builder) => $builder->where('price', '>=', $min))
            ->when(filled($max), fn (Builder $builder) => $builder->where('price', '<=', $max));
    }

    public function scopePriceRange(Builder $query, $min = null, $max = null): Builder
    {
        return $this->scopePriceBetween($query, $min, $max);
    }

    public function scopeAreaBetween(Builder $query, $min = null, $max = null): Builder
    {
        return $query
            ->when(filled($min), fn (Builder $builder) => $builder->where('area_sqft', '>=', $min))
            ->when(filled($max), fn (Builder $builder) => $builder->where('area_sqft', '<=', $max));
    }

    public function scopeAreaRange(Builder $query, $min = null, $max = null): Builder
    {
        return $this->scopeAreaBetween($query, $min, $max);
    }

    public function scopeAmenities(Builder $query, array|string|null $amenities): Builder
    {
        $items = is_string($amenities)
            ? array_filter(array_map('trim', explode(',', $amenities)))
            : array_filter((array) $amenities);

        if ($query->getModel()->usesMongoConnection()) {
            foreach ($items as $amenity) {
                $query->where('amenities', $amenity);
            }

            return $query;
        }

        foreach ($items as $amenity) {
            $query->whereJsonContains('amenities', $amenity);
        }

        return $query;
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        if (in_array($query->getModel()->getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            return $query->whereFullText('searchable_text', $this->mysqlBooleanSearchTerm($term), [
                'mode' => 'boolean',
            ]);
        }

        if ($query->getModel()->usesMongoConnection() && class_exists(Regex::class)) {
            $regex = new Regex(preg_quote($term, '/'), 'i');

            return $query->where(function (Builder $builder) use ($regex): void {
                $builder
                    ->where('searchable_text', 'regex', $regex)
                    ->orWhere('title', 'regex', $regex)
                    ->orWhere('description', 'regex', $regex)
                    ->orWhere('address', 'regex', $regex)
                    ->orWhere('city', 'regex', $regex)
                    ->orWhere('state', 'regex', $regex)
                    ->orWhere('property_type', 'regex', $regex);
            });
        }

        return $query->where(function (Builder $builder) use ($term): void {
            $builder
                ->where('searchable_text', 'like', "%{$term}%")
                ->orWhere('title', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")
                ->orWhere('address', 'like', "%{$term}%")
                ->orWhere('city', 'like', "%{$term}%")
                ->orWhere('state', 'like', "%{$term}%")
                ->orWhere('property_type', 'like', "%{$term}%");
        });
    }

    public function scopeWithinBoundingBox(
        Builder $query,
        float $north,
        float $south,
        float $east,
        float $west
    ): Builder {
        return $query
            ->whereBetween('latitude', [min($south, $north), max($south, $north)])
            ->whereBetween('longitude', [min($west, $east), max($west, $east)]);
    }

    public function scopeWithinRadius(Builder $query, float $latitude, float $longitude, float $radiusKm): Builder
    {
        $latDelta = $radiusKm / 111.0;
        $lngDelta = $radiusKm / max(1, 111.0 * cos(deg2rad($latitude)));

        return $query->withinBoundingBox(
            $latitude + $latDelta,
            $latitude - $latDelta,
            $longitude + $lngDelta,
            $longitude - $lngDelta
        );
    }

    public function buildSearchableText(): string
    {
        $amenities = collect($this->amenities ?? [])->filter()->implode(' ');

        return Str::squish(implode(' ', array_filter([
            $this->title,
            $this->description,
            $this->property_type,
            $this->address,
            $this->city,
            $this->state,
            $this->postal_code,
            $this->country,
            $amenities,
            $this->price,
            $this->bedrooms,
            $this->bathrooms,
            $this->area_sqft,
        ])));
    }

    public function primaryImageUrl(): ?string
    {
        return $this->publicMediaUrl($this->getFirstMedia('gallery'), ['preview', 'thumb']);
    }

    public function floorPlanImageUrl(): ?string
    {
        return $this->publicMediaUrl($this->getFirstMedia('floor-plans'), ['preview', 'thumb'])
            ?: $this->floor_plan_url
            ?: null;
    }

    /**
     * @return Collection<int, Media>
     */
    public function galleryMedia(): Collection
    {
        return $this->getMedia('gallery')
            ->filter(fn (Media $media): bool => $this->mediaFileExists($media))
            ->values();
    }

    public function seoTitle(): string
    {
        return Str::limit(sprintf(
            '%s for sale in %s | %s',
            $this->title,
            $this->city ?: $this->state ?: $this->country ?: 'Egypt',
            config('app.name', 'Prop Estate')
        ), 70, '');
    }

    public function seoDescription(): string
    {
        $fallback = sprintf(
            '%s %s with %s sqft listed at $%s.',
            ucfirst((string) $this->property_type),
            $this->city ? 'in '.$this->city : 'property',
            $this->area_sqft ? number_format($this->area_sqft) : 'available',
            number_format((float) $this->price, 0)
        );

        return Str::limit(Str::squish(strip_tags($this->description ?: $fallback)), 155, '');
    }

    /**
     * @return array<string, mixed>
     */
    public function structuredData(string $url, ?string $imageUrl = null): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'RealEstateListing',
            'name' => $this->title,
            'description' => $this->seoDescription(),
            'url' => $url,
            'image' => $imageUrl,
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $this->address,
                'addressLocality' => $this->city,
                'addressRegion' => $this->state,
                'postalCode' => $this->postal_code,
                'addressCountry' => $this->country,
            ]),
            'geo' => filled($this->latitude) && filled($this->longitude) ? [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) $this->latitude,
                'longitude' => (float) $this->longitude,
            ] : null,
            'floorSize' => $this->area_sqft ? [
                '@type' => 'QuantitativeValue',
                'value' => (int) $this->area_sqft,
                'unitText' => 'SQFT',
            ] : null,
            'numberOfRooms' => $this->bedrooms,
            'offers' => [
                '@type' => 'Offer',
                'price' => (float) $this->price,
                'priceCurrency' => 'USD',
                'availability' => 'https://schema.org/InStock',
            ],
        ]);
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    protected function supportsImageConversions(): bool
    {
        return extension_loaded('gd') || extension_loaded('imagick');
    }

    protected function publicMediaUrl(?Media $media, array $conversions = []): ?string
    {
        if (! $media || ! $this->mediaFileExists($media)) {
            return null;
        }

        return $conversions === []
            ? $media->getUrl()
            : $media->getAvailableUrl($conversions);
    }

    protected function mediaFileExists(Media $media): bool
    {
        return Storage::disk($media->disk)->exists($media->getPathRelativeToRoot());
    }

    public function usesMongoConnection(): bool
    {
        return in_array($this->getConnection()->getDriverName(), ['mongodb', 'mongo'], true);
    }

    protected function mysqlBooleanSearchTerm(string $term): string
    {
        $tokens = collect(preg_split('/\s+/', Str::lower($term)) ?: [])
            ->map(fn (string $token): string => trim($token, " \t\n\r\0\x0B+-~*()<>\"'"))
            ->map(fn (string $token): string => (string) preg_replace('/[^\pL\pN_]+/u', '', $token))
            ->filter(fn (string $token): bool => mb_strlen($token) >= 3)
            ->reject(fn (string $token): bool => in_array($token, [
                'and',
                'the',
                'for',
                'with',
                'near',
                'from',
            ], true))
            ->map(fn (string $token): string => '+'.$token.'*')
            ->values();

        return $tokens->isNotEmpty() ? $tokens->implode(' ') : $term;
    }
}
