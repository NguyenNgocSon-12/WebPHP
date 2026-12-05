<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveBrandRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return in_array($this->user()?->loai_tai_khoan, ['admin', 'nhan_vien'], true);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ten_thuong_hieu' => [
                'required',
                'string',
                'max:150',
                Rule::unique('thuong_hieu', 'ten_thuong_hieu')->ignore($this->route('brand')),
            ],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'ten_thuong_hieu.required' => 'Vui lòng nhập tên thương hiệu.',
            'ten_thuong_hieu.unique' => 'Tên thương hiệu đã tồn tại.',
        ];
    }
}
