<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    /** @use HasFactory<\Database\Factories\TemplateFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Use the slug column for implicit route model binding,
     * e.g. GET /api/templates/{template:slug}.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Fields that define the structure of this template.
     *
     * @return HasMany<TemplateField>
     */
    public function fields(): HasMany
    {
        return $this->hasMany(TemplateField::class);
    }

    /**
     * Itinerary blocks created from this template.
     *
     * @return HasMany<ItineraryBlock>
     */
    public function itineraryBlocks(): HasMany
    {
        return $this->hasMany(ItineraryBlock::class);
    }
}
