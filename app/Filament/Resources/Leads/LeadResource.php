<?php

namespace App\Filament\Resources\Leads;

use App\Filament\Resources\Leads\Pages\ManageLeads;
use App\Models\Lead;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'CRM';

    protected static ?string $recordTitleAttribute = 'buyer_name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('property_id')
                    ->relationship('property', 'title')
                    ->searchable()
                    ->required()
                    ->preload(),
                TextInput::make('buyer_name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('buyer_email')
                    ->email()
                    ->maxLength(255),
                TextInput::make('buyer_phone')
                    ->maxLength(30),
                Select::make('assigned_agent_id')
                    ->relationship('assignedAgent', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('stage')
                    ->required()
                    ->options([
                        Lead::STAGE_NEW => ucfirst(Lead::STAGE_NEW),
                        Lead::STAGE_CONTACTED => ucfirst(Lead::STAGE_CONTACTED),
                        Lead::STAGE_QUALIFIED => ucfirst(Lead::STAGE_QUALIFIED),
                        Lead::STAGE_PROPOSAL => ucfirst(Lead::STAGE_PROPOSAL),
                        Lead::STAGE_WON => ucfirst(Lead::STAGE_WON),
                        Lead::STAGE_LOST => ucfirst(Lead::STAGE_LOST),
                    ]),
                TextInput::make('budget_min')
                    ->numeric(),
                TextInput::make('budget_max')
                    ->numeric(),
                DateTimePicker::make('follow_up_at'),
                Textarea::make('notes')
                    ->columnSpanFull(),
                TextInput::make('source')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('buyer_name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('property.title')
                    ->label('Property')
                    ->searchable(),
                BadgeColumn::make('stage')
                    ->sortable(),
                TextColumn::make('assignedAgent.name')
                    ->label('Agent')
                    ->toggleable(),
                TextColumn::make('follow_up_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('stage')
                    ->options([
                        Lead::STAGE_NEW => ucfirst(Lead::STAGE_NEW),
                        Lead::STAGE_CONTACTED => ucfirst(Lead::STAGE_CONTACTED),
                        Lead::STAGE_QUALIFIED => ucfirst(Lead::STAGE_QUALIFIED),
                        Lead::STAGE_PROPOSAL => ucfirst(Lead::STAGE_PROPOSAL),
                        Lead::STAGE_WON => ucfirst(Lead::STAGE_WON),
                        Lead::STAGE_LOST => ucfirst(Lead::STAGE_LOST),
                    ]),
                SelectFilter::make('assigned_agent_id')
                    ->relationship('assignedAgent', 'name')
                    ->label('Agent'),
                SelectFilter::make('property_id')
                    ->relationship('property', 'title')
                    ->label('Property')
                    ->searchable(),
                Filter::make('open_leads')
                    ->label('Open leads')
                    ->query(fn (Builder $query): Builder => $query->open()),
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

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user?->isAdmin() || ($user?->can('manage leads') ?? false);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageLeads::route('/'),
        ];
    }
}
