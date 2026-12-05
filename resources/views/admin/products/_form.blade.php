@csrf
@if (isset($product)) @method('PUT') @endif
<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="ten_san_pham" class="field-label">Tên sản phẩm</label>
        <input id="ten_san_pham" name="ten_san_pham" value="{{ old('ten_san_pham', $product->ten_san_pham ?? '') }}" required maxlength="255" class="input-field">
        @error('ten_san_pham')
            <p data-error-for="ten_san_pham" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="danh_muc_id" class="field-label">Danh mục</label>
        <select id="danh_muc_id" name="danh_muc_id" required class="input-field"><option value="">Chọn danh mục</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('danh_muc_id', $product->danh_muc_id ?? '') === (string) $category->id)>{{ $category->ten_danh_muc }}</option>@endforeach</select>
        @error('danh_muc_id')
            <p data-error-for="danh_muc_id" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="thuong_hieu_id" class="field-label">Thương hiệu</label>
        <select id="thuong_hieu_id" name="thuong_hieu_id" class="input-field"><option value="">Không thương hiệu</option>@foreach ($brands as $brand)<option value="{{ $brand->id }}" @selected((string) old('thuong_hieu_id', $product->thuong_hieu_id ?? '') === (string) $brand->id)>{{ $brand->ten_thuong_hieu }}</option>@endforeach</select>
        @error('thuong_hieu_id')
            <p data-error-for="thuong_hieu_id" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="trang_thai" class="field-label">Trạng thái</label>
        <select id="trang_thai" name="trang_thai" required class="input-field"><option value="dang_ban" @selected(old('trang_thai', $product->trang_thai ?? 'dang_ban') === 'dang_ban')>Đang bán</option><option value="ngung_ban" @selected(old('trang_thai', $product->trang_thai ?? '') === 'ngung_ban')>Ngừng bán</option></select>
        @error('trang_thai')
            <p data-error-for="trang_thai" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
    <div x-data="{ previewUrl: {{ Js::from(isset($product) && $product->hinh_anh ? $product->imageUrl() : null) }}, fileName: '' }">
        <label for="hinh_anh" class="field-label">Hình ảnh (JPG, PNG, WEBP · tối đa 3 MB)</label>
        <div class="flex items-center gap-3">
            <template x-if="previewUrl">
                <img :src="previewUrl" alt="Xem trước hình ảnh" class="size-12 shrink-0 border border-line bg-bone object-cover" width="48" height="48">
            </template>
            <input
                id="hinh_anh"
                name="hinh_anh"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                class="input-field"
                @change="
                    const file = $event.target.files[0];
                    fileName = file ? file.name : '';
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = (e) => { previewUrl = e.target.result; };
                        reader.readAsDataURL(file);
                    }
                "
            >
        </div>

        @error('hinh_anh')
            <p data-error-for="hinh_anh" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror

    </div>
    <div class="sm:col-span-2">
        <label for="mo_ta" class="field-label">Mô tả</label>
        <textarea id="mo_ta" name="mo_ta" rows="5" maxlength="5000" class="input-field">{{ old('mo_ta', $product->mo_ta ?? '') }}</textarea>
        @error('mo_ta')
            <p data-error-for="mo_ta" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
        @enderror
    </div>
</div>
<div class="mt-6 flex flex-wrap gap-3"><button type="submit" class="btn-primary">{{ isset($product) ? 'Lưu thay đổi' : 'Tạo sản phẩm' }}</button><a href="{{ route('admin.products.index') }}" class="btn-outline">Hủy</a></div>
