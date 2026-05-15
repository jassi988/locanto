<?php

namespace App\Http\Requests\Ad;

use App\Models\AdSetting;
use App\Models\District;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreAdRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $settings = AdSetting::get();

        return [
            // Post info
            'title'            => ['required', 'string', 'min:5', 'max:150'],
            'description'      => ['required', 'string', 'min:20'],
            'state_id'         => ['required', 'exists:states,id'],
            'district_id'      => ['required', 'exists:districts,id'],

            // Mandatory personal info
            'name'             => ['required', 'string', 'max:100'],
            'gender'           => ['required', 'in:female,male,transgender,other'],
            'nationality'      => ['required', 'string', 'max:80'],
            'ethnicity'        => ['required', 'string', 'max:80'],
            'age'              => ['required', 'integer', 'min:18', 'max:99'],

            // Contact
            'whatsapp_number'  => ['required', 'regex:/^(\+?\d[\d\s\-]{7,14}\d)$/'],
            'alt_contact'      => ['nullable', 'regex:/^(\+?\d[\d\s\-]{7,14}\d)$/'],

            // Images (min 2, max 15 — from settings)
            'images'           => ['required', 'array', "min:{$settings->min_images}", "max:{$settings->max_images}"],
            'images.*'         => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // 5MB each

            // Services (at least 1, can be 100+)
            'services'         => ['required', 'array', 'min:1'],
            'services.*'       => ['exists:services,id'],

            // Optional body details
            'body_type'        => ['nullable', 'string', 'max:50'],
            'hair_color'       => ['nullable', 'string', 'max:50'],
            'breast_size'      => ['nullable', 'string', 'max:20'],
            'breast_type'      => ['nullable', 'in:Natural,Implants'],
            'height'           => ['nullable', 'string', 'max:30'],
            'weight'           => ['nullable', 'string', 'max:20'],
            'eye_color'        => ['nullable', 'string', 'max:30'],
            'skin_tone'        => ['nullable', 'string', 'max:30'],

            // Action
            'action'           => ['required', 'in:draft,publish'],
        ];
    }

    public function messages(): array
    {
        return [
            'images.min'            => 'Please upload at least ' . AdSetting::get()->min_images . ' images.',
            'images.max'            => 'You can upload a maximum of ' . AdSetting::get()->max_images . ' images.',
            'images.*.image'        => 'Each file must be a valid image.',
            'images.*.max'          => 'Each image must be under 5MB.',
            'services.min'          => 'Please select at least 1 service.',
            'age.min'               => 'Age must be 18 or older.',
            'whatsapp_number.regex' => 'Please enter a valid WhatsApp number.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $districtId = $this->input('district_id');
            $stateId = $this->input('state_id');

            if (! $districtId || ! $stateId) {
                return;
            }

            $district = District::query()->find($districtId);

            if (! $district || (int) $district->state_id !== (int) $stateId) {
                $validator->errors()->add('district_id', 'Please select a district that belongs to the selected state.');
            }
        });
    }
}
