<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // allow all users for now
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'email'      => 'nullable|email|unique:contacts,email',
            'phone'      => 'nullable|string|max:20',
            'company'    => 'nullable|string|max:255',
            'notes'      => 'nullable|string',
        ];
    }
}
