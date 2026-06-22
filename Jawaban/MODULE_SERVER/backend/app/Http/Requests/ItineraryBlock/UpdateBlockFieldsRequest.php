<?php

namespace App\Http\Requests\ItineraryBlock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateBlockFieldsRequest extends FormRequest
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
            'fields' => ['required', 'array', 'min:1'],
            'fields.*.field_id' => ['required', 'integer', Rule::exists('template_fields', 'id')],
            'fields.*.value' => ['nullable', 'string'],
        ];
    }

    /**
     * Ensure every submitted field_id actually belongs to the template
     * that the target block was built from.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $block = $this->route('block');

            if (! $block || $validator->errors()->has('fields')) {
                return;
            }

            $validTemplateFieldIds = $block->template->fields()->pluck('id')->all();

            foreach ((array) $this->input('fields', []) as $index => $field) {
                $fieldId = $field['field_id'] ?? null;

                if ($fieldId !== null && ! in_array((int) $fieldId, $validTemplateFieldIds, true)) {
                    $validator->errors()->add(
                        "fields.{$index}.field_id",
                        'This field does not belong to the block\'s template.'
                    );
                }
            }
        });
    }
}
