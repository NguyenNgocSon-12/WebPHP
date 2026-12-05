<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProductRequest extends FormRequest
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
            'danh_muc_id' => ['required', 'integer', 'exists:danh_muc,id'],
            'thuong_hieu_id' => ['nullable', 'integer', 'exists:thuong_hieu,id'],
            'ten_san_pham' => ['required', 'string', 'max:255'],
            'mo_ta' => ['nullable', 'string', 'max:5000'],
            'hinh_anh' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'trang_thai' => ['required', Rule::in(['dang_ban', 'ngung_ban'])],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'danh_muc_id.required' => 'Vui lòng chọn danh mục.',
            'danh_muc_id.exists' => 'Danh mục không tồn tại.',
            'thuong_hieu_id.exists' => 'Thương hiệu không tồn tại.',
            'ten_san_pham.required' => 'Vui lòng nhập tên sản phẩm.',
            'hinh_anh.image' => 'Tệp tải lên phải là hình ảnh.',
            'hinh_anh.max' => 'Hình ảnh không được lớn hơn 3 MB.',
            'trang_thai.required' => 'Vui lòng chọn trạng thái.',
        ];
    }
}
