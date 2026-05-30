<?php

namespace App\Http\Requests\Users;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class AccountRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255','unique:'.User::class],
            'password' => ['required','min:6','regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!$#%]).*$/'],
            'dob' => ['required','before:today'],
        ];
    }

    public function messages():array
    {
        return [
            'name.required' => 'Name bat buoc phai nhap',
            'email.required' => 'Email bat buoc phai nhap',
            'password.required' => 'Password bat buoc phai nhap',
            'dob.required' => 'Date of birth bat buoc phai nhap',
        ];
    }
}
