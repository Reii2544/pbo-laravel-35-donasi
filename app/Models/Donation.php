<?php

namespace App\Models;

use Database\Factories\DonationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Represents a donation transaction persisted against a user and campaign. */
#[Fillable([
    'user_id', 'campaign_id', 'receipt_code', 'donor_name', 'amount',
    'operational_fee', 'net_amount', 'payment_method', 'status', 'notes',
])]
class Donation extends Model
{
    /** @use HasFactory<DonationFactory> */
    use HasFactory;

    /** Returns the donor owning this transaction. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Returns the campaign receiving this donation. */
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    /** Casts all monetary values to two-decimal strings. */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'operational_fee' => 'decimal:2',
            'net_amount' => 'decimal:2',
        ];
    }
}
