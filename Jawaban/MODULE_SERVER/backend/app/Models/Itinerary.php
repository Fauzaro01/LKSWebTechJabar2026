<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Itinerary extends Model
{
    /** @use HasFactory<\Database\Factories\ItineraryFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'summary',
        'user_id',
    ];

    /**
     * Use the slug column for implicit route model binding,
     * e.g. GET /api/itineraries/{itinerary:slug}.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * The user who owns this itinerary.
     *
     * @return BelongsTo<User, Itinerary>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Blocks composing this itinerary, ordered by their position.
     *
     * @return HasMany<ItineraryBlock>
     */
    public function blocks(): HasMany
    {
        return $this->hasMany(ItineraryBlock::class)->orderBy('position');
    }
}
