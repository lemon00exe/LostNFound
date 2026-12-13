<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:100', 'unique:pengguna,email'],
            'no_kontak' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'password'  => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama'      => 'nama lengkap',
            'no_kontak' => 'nomor kontak',
        ];
    }

    public function messages(): array
    {
        return [
            'no_kontak.regex' => 'Nomor kontak harus nomor HP Indonesia yang valid, contoh 081234567890.',
            'email.unique'    => 'Email ini sudah terdaftar.',
        ];
    }
}
