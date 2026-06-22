<?php

namespace App\Support;

use App\Models\ItineraryBlock;
use Illuminate\Support\Collection;

/**
 * Produces the complete list of a block's template fields (in field
 * definition order), each annotated with its currently saved value
 * (or null when the user has not filled it in yet).
 */
class BlockFieldFormatter
{
    /**
     * @return Collection<int, \App\Models\TemplateField>
     */
    public static function format(ItineraryBlock $block): Collection
    {
        $block->loadMissing(['template.fields', 'fieldValues']);

        $valuesByFieldId = $block->fieldValues->keyBy('template_field_id');

        return $block->template->fields
            ->sortBy('id')
            ->values()
            ->map(function ($field) use ($valuesByFieldId) {
                $field->setAttribute(
                    'value',
                    $valuesByFieldId->get($field->id)?->value
                );

                return $field;
            });
    }
}
