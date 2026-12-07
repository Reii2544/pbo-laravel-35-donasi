<?php

namespace App\Models;

use Database\Factories\CampaignCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Represents a classification shared by donation campaigns. */
#[Fillable(['name', 'slug', 'description'])]
class CampaignCategory extends Model
{
    /** @use HasFactory<CampaignCategoryFactory> */
    use HasFactory;

    /** Returns campaigns grouped under this category. */
    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }
}
