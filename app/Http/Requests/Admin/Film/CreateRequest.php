<?php

namespace App\Http\Requests\Admin\Film;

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
            'name' => 'required|min:3|max:255',
            'description' => 'required',
            'image_big' => 'required|image|max:10240',
            'image_1' => 'required|image|max:10240',
            'image_2' => 'required|image|max:10240',
            'image_3' => 'required|image|max:10240',
            'demo' => 'required',
            'time'=>'required',
            'film_category_id' => 'required',
            'cinema_film_id' => 'required',
        ];
    }

    public function messages():array
    {
        return [
            'name.required' => 'Name bat buoc phai nhap',
            'description.required' => 'Description bat buoc phai nhap',
            'image_url.required' => 'Image bat buoc phai nhap',
            'time.required' => 'Time bat buoc phai nhap',
            'film_category_id.required' => 'Film Category bat buoc phai nhap',
            'cinema_film_id.required' => 'Cinema Film bat buoc phai nhap',
        ];
    }
}
