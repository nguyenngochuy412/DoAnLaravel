<?php

namespace App\Http\Requests\ChairCategory;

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
            'row' => 'required|max:1|regex:/^[A-Z]*$/u|',
            'col' => 'required|numeric|min:1|max:20',
            'price' => 'required|numeric|min:0|max:9999',
            'time_id' => 'required',
        ];
    }
    public function messages():array
    {
        return [
            'name.required' => 'name buoc phai nhap',
            'row.required' => 'row buoc phai nhap ',
            'row.max' => 'row chi duoc 1 chu cai ',
            'row.regex' => 'row phai viet hoa',
            'col.required' => 'col buoc phai nhap',
            'col.min' => 'col phai lon hon :min',
            'col.max' => 'col phai be hon :max',
            'price.required' => 'price buoc phai nhap',
            'time_id.required' => 'Room bat buoc phai chon',
        ];
    }
}
