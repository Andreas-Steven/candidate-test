<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLayupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:clt_layups,name,' . $this->layup->id . ',id,supplier_id,' . $this->layup->supplier_id,
        ];
    }
}
