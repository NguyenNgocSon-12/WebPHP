<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SearchProductRequest extends FormRequest
{
    protected $redirectRoute = 'admin.products.index';

    public function authorize(): bool
    {
        return in_array($this->user()?->loai_tai_khoan, ['admin', 'nhan_vien'], true);
    }

    public function rules(): array
    {
        return ['q' => ['nullable', 'string', 'max:191']];
    }
}
