<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => 'required|file|mimes:json|max:10240',
            'strategy' => 'required|in:overwrite,skip',
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                if ($this->file('file')) {
                    $content = file_get_contents($this->file('file')->getRealPath());
                    $data = json_decode($content, true);

                    if (!$data || !isset($data['supplier'], $data['layups'])) {
                        $validator->errors()->add('file', 'Invalid JSON structure. Must contain "supplier" and "layups" keys.');
                    }
                }
            },
        ];
    }
}
