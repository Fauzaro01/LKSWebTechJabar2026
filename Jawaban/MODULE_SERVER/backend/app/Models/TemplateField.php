<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * A single field belonging to a Template (e.g. "destination", "cover_image").
 *
 * The `name` column stores the machine-readable key for the field
 * (snake_case, e.g. "trip_dates") which doubles as its slug. A
 * human-friendly label (e.g. "Trip Dates") is derived on the fly via
 * the `label` accessor and exposed as `name` in API responses, while
 * the raw key is exposed as `slug` — see TemplateFieldResource.
 */
class TemplateField extends Model
{
    /** @use HasFactory<\Database\Factories\TemplateFieldFactory> */
    use HasFactory;

    public const TYPE_TEXT = 'text';

    public const TYPE_IMAGE = 'image';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'type',
        'template_id',
    ];

    /**
     * The template this field belongs to.
     *
     * @return BelongsTo<Template, TemplateField>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    /**
     * Values filled in for this field across all itinerary blocks.
     *
     * @return HasMany<BlockFieldValue>
     */
    public function values(): HasMany
    {
        return $this->hasMany(BlockFieldValue::class);
    }

    /**
     * The raw machine key (e.g. "cover_image") used as the field slug.
     */
    public function getSlugAttribute(): string
    {
        return $this->name;
    }

    /**
     * Human-readable label derived from the raw key (e.g. "Cover Image").
     */
    public function getLabelAttribute(): string
    {
        return Str::of($this->name)->replace('_', ' ')->title()->toString();
    }
}
