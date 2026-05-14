<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    use HasFactory;

    public const STAGE_NEW = 'new';

    public const STAGE_CONTACTED = 'contacted';

    public const STAGE_QUALIFIED = 'qualified';

    public const STAGE_PROPOSAL = 'proposal';

    public const STAGE_WON = 'won';

    public const STAGE_LOST = 'lost';

    protected $fillable = [
        'property_id',
        'buyer_name',
        'buyer_email',
        'buyer_phone',
        'assigned_agent_id',
        'stage',
        'budget_min',
        'budget_max',
        'follow_up_at',
        'notes',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'budget_min' => 'decimal:2',
            'budget_max' => 'decimal:2',
            'follow_up_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function assignedAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_agent_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(LeadTask::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereNotIn('stage', [self::STAGE_WON, self::STAGE_LOST]);
    }

    public function scopeAssignedTo(Builder $query, ?int $userId): Builder
    {
        return filled($userId) ? $query->where('assigned_agent_id', $userId) : $query;
    }

    public function isOpen(): bool
    {
        return in_array($this->stage, [self::STAGE_NEW, self::STAGE_CONTACTED, self::STAGE_QUALIFIED, self::STAGE_PROPOSAL], true);
    }
}
