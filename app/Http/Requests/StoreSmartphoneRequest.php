<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSmartphoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand'   => 'required|string|max:100',
            'model'   => 'required|string|max:100',
            'storage' => 'required|integer|min:16',
        ];
    }
}