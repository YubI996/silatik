<?php

namespace App\Http\Requests\ReportCatalog;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReportCatalogRequest extends FormRequest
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
            'report_name' => ['required'],
            'report_desc' => ['required'],
            'catalog_status' => ['required'],
            
        ];
    }
}
