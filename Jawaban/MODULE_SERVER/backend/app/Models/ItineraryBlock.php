<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItineraryBlock extends Model
{
    /** @use HasFactory<\Database\Factories\ItineraryBlockFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'itinerary_id',
        'template_id',
        'position',
    ];

    /**
     * The itinerary this block belongs to.
     *
     * @return BelongsTo<Itinerary, ItineraryBlock>
     */
    public function itinerary(): BelongsTo
    {
        return $this->belongsTo(Itinerary::class);
    }

    /**
     * The template this block is based on.
     *
     * @return BelongsTo<Template, ItineraryBlock>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    /**
     * Field values filled in for this specific block instance.
     *
     * @return HasMany<BlockFieldValue>
     */
    public function fieldValues(): HasMany
    {
        return $this->hasMany(BlockFieldValue::class);
    }
}
