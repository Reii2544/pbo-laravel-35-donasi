<?php

namespace App\Models;

use Database\Factories\DisbursementFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Represents a fund disbursement made by a campaign. */
#[Fillable([
    'campaign_id', 'disbursement_code', 'recipient_name', 'recipient_category',
    'amount', 'disbursed_at', 'notes',
])]
class Disbursement extends Model
{
    /** @use HasFactory<DisbursementFactory> */
    use HasFactory;

    /** Returns the campaign funding this disbursement. */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    /** Casts the disbursement date and amount. */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'disbursed_at' => 'date',
        ];
    }
}
