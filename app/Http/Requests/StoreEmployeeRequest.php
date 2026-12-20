<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'branch_ids' => [
                'required',
                'array',
                'min:1',
            ],
            'contact_number' => [
                'required',
                'string',
                'max:20',
            ],

            'branch_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:branches,id',
            ],
        ];
    }
}
