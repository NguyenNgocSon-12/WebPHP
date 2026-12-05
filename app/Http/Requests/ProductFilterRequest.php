<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductFilterRequest extends FormRequest
{
    // Lọc sai thì về URL sạch, tránh chuyển lại URL lỗi gây lặp vô hạn.
    protected $redirectRoute = 'products.index';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:191'],
            'category' => ['nullable', 'string', 'exists:danh_muc,ten_danh_muc'],
            'categories' => ['nullable', 'array', 'max:100'],
            'categories.*' => ['string', 'exists:danh_muc,ten_danh_muc'],
            'brands' => ['nullable', 'array', 'max:100'],
            'brands.*' => ['string', 'exists:thuong_hieu,ten_thuong_hieu'],
            'max_price' => ['nullable', 'integer', 'min:0', 'max:9999999999'],
            'sort' => ['nullable', Rule::in(['featured', 'newest', 'price-asc', 'price-desc'])],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
