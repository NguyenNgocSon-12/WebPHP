<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProductVariantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return in_array($this->user()?->loai_tai_khoan, ['admin', 'nhan_vien'], true);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sku' => strtoupper($this->string('sku')->trim()->toString()),
            'kich_thuoc' => $this->string('kich_thuoc')->trim()->toString(),
            'mau_sac' => $this->string('mau_sac')->trim()->toString(),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'san_pham_id' => ['required', 'integer', 'exists:san_pham,id'],
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('bien_the_san_pham', 'sku')->ignore($this->route('variant')),
            ],
            'kich_thuoc' => ['nullable', 'string', 'max:30'],
            'mau_sac' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('bien_the_san_pham', 'mau_sac')
                    ->where(fn (Builder $query): Builder => $query
                        ->where('san_pham_id', $this->input('san_pham_id'))
                        ->where('kich_thuoc', $this->input('kich_thuoc', '')))
                    ->ignore($this->route('variant')),
            ],
            'gia' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'so_luong' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'san_pham_id.required' => 'Vui lòng chọn sản phẩm.',
            'san_pham_id.exists' => 'Sản phẩm không tồn tại.',
            'sku.required' => 'Vui lòng nhập SKU.',
            'sku.unique' => 'SKU đã tồn tại.',
            'mau_sac.unique' => 'Sản phẩm đã có biến thể với kích thước và màu sắc này.',
            'gia.required' => 'Vui lòng nhập giá bán.',
            'gia.min' => 'Giá bán không được âm.',
            'so_luong.required' => 'Vui lòng nhập tồn kho.',
            'so_luong.min' => 'Tồn kho không được âm.',
        ];
    }
}
