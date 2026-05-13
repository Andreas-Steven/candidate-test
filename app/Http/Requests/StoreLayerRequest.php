<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'layer_order' => 'required|integer|min:1|unique:clt_layers,layer_order,NULL,id,layup_id,' . $this->layup->id,
            'thickness' => 'required|numeric|min:0.01',
            'width' => 'required|numeric|min:0.01',
            'angle' => 'required|numeric|min:0|max:360',
        ];
    }
}
