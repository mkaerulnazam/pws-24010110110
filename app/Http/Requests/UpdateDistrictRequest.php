<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $requiredRule = $this->isMethod('put') ? 'required' : 'sometimes';
        $districtId = $this->route('district')?->id;

        return [
            'city_id' => [
                $requiredRule,
                'integer',
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $requiredRule,
                'string',
                'max:10',
                Rule::unique('districts', 'code')->ignore($districtId),
            ],
            'name' => [$requiredRule, 'string', 'max:100'],
        ];
    }
}