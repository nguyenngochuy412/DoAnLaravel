<?php

namespace App\Http\Requests\admin\FoodDrinks;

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
            'price' => 'required|numeric|min:0|max:9999',
            'image_url' => 'required|image|max:10240',
            'qty' => 'required|numeric|min:0|max:999',
            'cinema_food_drinks_id' => 'required',
        ];
    }

    public function messages():array
    {
        return [
            'name.required' => 'Name bat buoc phai nhap',
            'price.required' => 'Price bat buoc phai nhap',
            'image_url.required' => 'Image bat buoc phai nhap',
            'qty.required' => 'Quanlity bat buoc phai nhap',
            'cinema_food_drinks_id.required' => 'Cinema Food Drinks bat buoc phai nhap',
        ];
    }
}
