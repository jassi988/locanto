<?php

namespace App\Http\Requests\Ad;

use App\Models\AdSetting;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAdRequest extends StoreAdRequest
{
    public function rules(): array
    {
        $rules = parent::rules();

        // Images optional on update (only if new ones uploaded)
        $settings          = AdSetting::get();
        $rules['images']   = ['nullable', 'array', "max:{$settings->max_images}"];
        $rules['images.*'] = ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
        $rules['action']   = ['required', 'in:draft,publish,save'];

        // Keep existing images array (IDs to retain)
        $rules['existing_images']   = ['nullable', 'array'];
        $rules['existing_images.*'] = ['exists:ad_images,id'];

        return $rules;
    }
}
