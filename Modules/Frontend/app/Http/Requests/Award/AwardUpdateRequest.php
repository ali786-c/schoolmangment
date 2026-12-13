<?php

namespace Modules\Frontend\Http\Requests\Award;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Frontend\Models\Award;

class AwardUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(array_keys(Award::CATEGORIES))],
            'name' => 'required|string|max:191',
            'subtitle' => 'nullable|string|max:191',
            'photo' => 'nullable|image|max:4096',
            'description' => 'nullable|string|max:1000',
            'period_label' => 'nullable|string|max:191',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
