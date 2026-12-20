<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSmartphoneRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rule = $this->isMethod('patch') ? 'sometimes|required' : 'required';

        return [
            'brand'   => "$rule|string|max:100",
            'model'   => "$rule|string|max:100",
            'storage' => "$rule|integer|min:16",
        ];
    }
}