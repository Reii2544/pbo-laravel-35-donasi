<?php

namespace App\Models;

use Database\Factories\CampaignFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Represents a persisted donation program and its financial summary. */
#[Fillable([
    'campaign_category_id', 'title', 'slug', 'type', 'description', 'image_path',
    'target_amount', 'collected_amount', 'disbursed_amount', 'status', 'deadline',
])]
class Campaign extends Model
{
    /** @use HasFactory<CampaignFactory> */
    use HasFactory;

    /** Returns the category owning this campaign. */
    public function campaignCategory(): BelongsTo
    {
        return $this->belongsTo(CampaignCategory::class);
    }

    /** Returns donations received by this campaign. */
    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /** Returns fund disbursements made by this campaign. */
    public function disbursements(): HasMany
    {
        return $this->hasMany(Disbursement::class);
    }

    /** Encapsulates campaign fundraising progress in the domain model. */
    public function getProgressPercentageAttribute(): float
    {
        return min((float) $this->collected_amount / max((float) $this->target_amount, 1) * 100, 100);
    }

    /** Casts financial values and deadlines to application-friendly types. */
    protected function casts(): array
    {
        return [
            'target_amount' => 'decimal:2',
            'collected_amount' => 'decimal:2',
            'disbursed_amount' => 'decimal:2',
            'deadline' => 'date',
        ];
    }
}
