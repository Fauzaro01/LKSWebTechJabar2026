<?php

namespace App\Http\Requests\ItineraryBlock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ReorderBlocksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'blocks' => ['required', 'array', 'min:1'],
            'blocks.*' => ['required', 'integer', Rule::exists('itinerary_blocks', 'id')],
        ];
    }

    /**
     * Ensure every block id in the payload actually belongs to the
     * itinerary referenced in the route, and that the full set of
     * the itinerary's blocks is represented exactly once each.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $itinerary = $this->route('itinerary');

            if (! $itinerary || $validator->errors()->has('blocks')) {
                return;
            }

            $ownedBlockIds = $itinerary->blocks()->pluck('id')->all();
            $submittedBlockIds = (array) $this->input('blocks', []);

            $foreign = array_diff($submittedBlockIds, $ownedBlockIds);
            if (! empty($foreign)) {
                $validator->errors()->add('blocks', 'One or more blocks do not belong to this itinerary.');

                return;
            }

            if (count($submittedBlockIds) !== count($ownedBlockIds)
                || count(array_unique($submittedBlockIds)) !== count($ownedBlockIds)) {
                $validator->errors()->add('blocks', 'The blocks array must include every block of this itinerary exactly once.');
            }
        });
    }
}
