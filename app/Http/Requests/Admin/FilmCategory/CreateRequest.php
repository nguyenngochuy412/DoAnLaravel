<?php

namespace App\Http\Requests\Admin\FilmCategory;

use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest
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
            'name' => 'required|min:5|max:255',
            'note' => 'required|min:5|max:255',
        ];
    }
    public function messages():array
    {
        return [
            'name.required' => 'Name bat buoc phai nhap',
            'note.required' => 'Note bat buoc phai nhap',
        ];
    }
}
