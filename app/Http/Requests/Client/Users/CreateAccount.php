<?php

namespace App\Http\Requests\Client\Users;

use Illuminate\Foundation\Http\FormRequest;

class CreateAccount extends FormRequest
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
            'name' => 'required|min:3|max:255',
            'price' => 'required|numeric|min:0|max:999999',
            'short_description' => 'required',
            'description' => 'required',
            'qty' => 'required|numeric|min:0|max:999999',
            'image_url' => 'required|image|max:10240',
            'status' => 'required',
            'product_category_id' => 'required',
        ];
    }
}
