<?php

namespace App\Http\Requests;

use App\Rules\Cpf;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OnboardingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $states = ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];

        return [
            'name' => ['required', 'string', 'max:120'],
            'cpf' => ['nullable', 'string', 'max:14', new Cpf],
            'landlord_city' => ['nullable', 'string', 'max:120'],
            'nickname' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:255'],
            'property_city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'size:2', Rule::in($states)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
