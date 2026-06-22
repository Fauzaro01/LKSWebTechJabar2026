<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockFieldValue extends Model
{
    /** @use HasFactory<\Database\Factories\BlockFieldValueFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'itinerary_block_id',
        'template_field_id',
        'value',
    ];

    /**
     * The itinerary block this value belongs to.
     *
     * @return BelongsTo<ItineraryBlock, BlockFieldValue>
     */
    public function itineraryBlock(): BelongsTo
    {
        return $this->belongsTo(ItineraryBlock::class);
    }

    /**
     * The template field this value fills in.
     *
     * @return BelongsTo<TemplateField, BlockFieldValue>
     */
    public function templateField(): BelongsTo
    {
        return $this->belongsTo(TemplateField::class);
    }
}
