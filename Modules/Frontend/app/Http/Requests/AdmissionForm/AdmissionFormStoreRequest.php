<?php

namespace Modules\Frontend\Http\Requests\AdmissionForm;

use Illuminate\Foundation\Http\FormRequest;

class AdmissionFormStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // Academic
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'nullable|exists:sections,id',
            'group_id' => 'nullable|exists:student_groups,id',

            // Student
            'first_name' => 'required|string|max:50',
            'last_name' => 'nullable|string|max:50',

            'father_name' => 'nullable|string|max:100',
            'mother_name' => 'nullable|string|max:100',

            'email' => ['nullable', 'email'], // legacy, mapped from guardian_email

            'phone' => ['nullable', 'string', 'max:30'], // legacy, mapped from guardian_phone

            'birthday' => 'nullable|date',
            'admission_date' => 'nullable|date',

            'gender' => 'nullable|string|max:20',
            'blood_group' => 'nullable|string|max:10',
            'religion' => 'nullable|string|max:30',

            'address' => 'nullable|string',

            // Admission
            'registration_no' => ['nullable'],

            'previous_school' => 'nullable|string|max:255',
            'previous_class' => 'nullable|string|max:100',

            // Guardian
            'guardian_name' => 'nullable|string|max:100',
            'guardian_email' => 'nullable|email|max:100',
            'guardian_phone' => 'required|string|max:30',
            'guardian_relation' => 'nullable|string|max:50',
            'guardian_address' => 'nullable|string',
            'guardian_occupation' => 'nullable|string|max:150',
            'guardian_monthly_income' => 'nullable|numeric|min:0',
            'is_orphan' => 'nullable|boolean',
            'is_disabled' => 'nullable|boolean',

            // Others
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'remarks' => 'nullable|string|max:500',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
