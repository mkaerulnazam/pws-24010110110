<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $requiredRule = $this->isMethod('put') ? 'required' : 'sometimes';
        $cityId = $this->route('city')?->id;

        return [
            'province_id' => [
                $requiredRule,
                'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $requiredRule,
                'string',
                'max:10',
                Rule::unique('cities', 'code')->ignore($cityId),
            ],
            'name' => [$requiredRule, 'string', 'max:100'],
        ];
    }
}