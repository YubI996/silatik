<?php

namespace App\Http\Requests\MyRequest;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMyRequestRequest extends FormRequest
{
    /**
     * Determine if authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'report_catalog_id' => ['required'],
            'ms_object_pelaporan_id' => ['required'],
            'name' => ['required'],
            'subject' => ['required'],
            'description' => ['required'],
            'no_telephone' => ['required'],
            'latitude' => ['nullable'],
            'longitude' => ['nullable'],
            'status' => ['required'],            
        ];
    }
}
