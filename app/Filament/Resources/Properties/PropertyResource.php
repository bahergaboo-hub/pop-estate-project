<?php

namespace App\Filament\Resources\Properties;

use App\Filament\Resources\Properties\Pages\ManageProperties;
use App\Models\Property;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PropertyResource extends Resource
{
    protected static ?string $model = Property::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Real Estate';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),
                TextInput::make('slug')
                    ->maxLength(255)
                    ->helperText('Leave blank to auto-generate from the title.'),
                Select::make('property_type')
                    ->required()
                    ->options([
                        'apartment' => 'Apartment',
                        'villa' => 'Villa',
                        'townhouse' => 'Townhouse',
                        'penthouse' => 'Penthouse',
                        'office' => 'Office',
                        'commercial' => 'Commercial',
                    ]),
                Select::make('status')
                    ->required()
                    ->default(Property::STATUS_PENDING)
                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                    ->options([
                        Property::STATUS_DRAFT => ucfirst(Property::STATUS_DRAFT),
                        Property::STATUS_PENDING => ucfirst(Property::STATUS_PENDING),
                        Property::STATUS_APPROVED => ucfirst(Property::STATUS_APPROVED),
                        Property::STATUS_REJECTED => ucfirst(Property::STATUS_REJECTED),
                    ]),
                TextInput::make('price')
                    ->numeric()
                    ->required(),
                TextInput::make('bedrooms')
                    ->numeric(),
                TextInput::make('bathrooms')
                    ->numeric(),
                TextInput::make('area_sqft')
                    ->numeric(),
                TextInput::make('address')
                    ->required()
                    ->maxLength(255),
                TextInput::make('city')
                    ->maxLength(255),
                TextInput::make('state')
                    ->maxLength(255),
                TextInput::make('postal_code')
                    ->maxLength(20),
                TextInput::make('country')
                    ->maxLength(255),
                TextInput::make('latitude')
                    ->numeric(),
                TextInput::make('longitude')
                    ->numeric(),
                Select::make('submitted_by_id')
                    ->relationship('submittedBy', 'name')
                    ->default(fn (): ?int => auth()->id())
                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                    ->searchable()
                    ->preload(),
                Select::make('approved_by_id')
                    ->relationship('approvedBy', 'name')
                    ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false)
                    ->searchable()
                    ->preload(),
                Select::make('amenities')
                    ->multiple()
                    ->options([
                        'pool' => 'Pool',
                        'parking' => 'Parking',
                        'gym' => 'Gym',
                        'garden' => 'Garden',
                        'security' => 'Security',
                        'elevator' => 'Elevator',
                        'balcony' => 'Balcony',
                        'smart home' => 'Smart home',
                    ]),
                TextInput::make('virtual_tour_url')
                    ->url()
                    ->maxLength(255),
                TextInput::make('floor_plan_url')
                    ->url()
                    ->maxLength(255),
                FileUpload::make('gallery_images')
                    ->label('Gallery images')
                    ->multiple()
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->rules(['mimes:jpg,jpeg,png,webp'])
                    ->disk('public')
                    ->directory('property-media/gallery')
                    ->visibility('public')
                    ->preserveFilenames()
                    ->maxSize(5120)
                    ->helperText('Upload one or more listing photos. They will be added to the gallery after save.'),
                FileUpload::make('floor_plan_files')
                    ->label('Floor plan files')
                    ->multiple()
                    ->disk('public')
                    ->directory('property-media/floor-plans')
                    ->visibility('public')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'application/pdf'])
                    ->preserveFilenames()
                    ->maxSize(5120)
                    ->helperText('Upload floor plan images or PDFs.'),
                Toggle::make('featured'),
                DateTimePicker::make('listed_at'),
                DateTimePicker::make('approved_at'),
                DateTimePicker::make('rejected_at'),
                Textarea::make('rejection_note')
                    ->columnSpanFull(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user?->isAdmin()) {
            return $query;
        }

        if ($user?->isBroker()) {
            return $query->where('submitted_by_id', $user->id);
        }

        return $query->whereIn($query->getModel()->getKeyName(), []);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                BadgeColumn::make('property_type')
                    ->sortable(),
                TextColumn::make('city')
                    ->searchable(),
                TextColumn::make('price')
                    ->money('USD')
                    ->sortable(),
                BadgeColumn::make('status')
                    ->sortable(),
                TextColumn::make('submittedBy.name')
                    ->label('Submitted by')
                    ->toggleable(),
                ToggleColumn::make('featured')
                    ->label('Featured'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        Property::STATUS_DRAFT => ucfirst(Property::STATUS_DRAFT),
                        Property::STATUS_PENDING => ucfirst(Property::STATUS_PENDING),
                        Property::STATUS_APPROVED => ucfirst(Property::STATUS_APPROVED),
                        Property::STATUS_REJECTED => ucfirst(Property::STATUS_REJECTED),
                    ]),
                SelectFilter::make('property_type')
                    ->options([
                        'apartment' => 'Apartment',
                        'villa' => 'Villa',
                        'townhouse' => 'Townhouse',
                        'penthouse' => 'Penthouse',
                        'office' => 'Office',
                        'commercial' => 'Commercial',
                    ]),
                Filter::make('price_range')
                    ->label('Price range')
                    ->schema([
                        TextInput::make('price_min')
                            ->label('Min price')
                            ->numeric(),
                        TextInput::make('price_max')
                            ->label('Max price')
                            ->numeric(),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->priceRange(
                        $data['price_min'] ?? null,
                        $data['price_max'] ?? null
                    )),
                Filter::make('area_range')
                    ->label('Area range')
                    ->schema([
                        TextInput::make('area_min')
                            ->label('Min area')
                            ->numeric(),
                        TextInput::make('area_max')
                            ->label('Max area')
                            ->numeric(),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->areaRange(
                        $data['area_min'] ?? null,
                        $data['area_max'] ?? null
                    )),
                TernaryFilter::make('featured'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageProperties::route('/'),
        ];
    }
}
