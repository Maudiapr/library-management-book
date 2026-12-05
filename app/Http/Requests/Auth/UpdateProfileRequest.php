<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    protected $errorBag = 'updateProfile';

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'username' => [
                'required',
                'string',
                'min:6',
                'max:20',
                Rule::unique('users', 'username')
                    ->ignore($this->user()),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($this->user()),
            ],

            'password' => [
                'nullable',
                'required_with:password_confirmation',
                'string',
                'min:8',
                'confirmed',
            ],

            'password_confirmation' => [
                'nullable',
                'required_with:password',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Please enter your username.',
            'username.min' => 'The username must be at least 6 characters long.',
            'username.max' => 'The username must not exceed 20 characters.',
            'username.unique' => 'This username is already taken.',

            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',

            'password.required_with' => 'Please enter your new password.',
            'password.min' => 'The password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',

            'password_confirmation.required_with' => 'Please confirm your new password.',
        ];
    }
}