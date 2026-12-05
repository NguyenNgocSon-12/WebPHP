@csrf
@if (isset($variant)) @method('PUT') @endif
<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2"><label for="san_pham_id" class="field-label">Sản phẩm</label><select id="san_pham_id" name="san_pham_id" required class="input-field"><option value="">Chọn sản phẩm</option>@foreach ($products as $product)<option value="{{ $product->id }}" @selected((string) old('san_pham_id', $variant->san_pham_id ?? '') === (string) $product->id)>{{ $product->ten_san_pham }}</option>@endforeach</select></div>
    <div><label for="sku" class="field-label">SKU</label><input id="sku" name="sku" value="{{ old('sku', $variant->sku ?? '') }}" required maxlength="100" class="input-field uppercase"></div>
    <div><label for="gia" class="field-label">Giá bán</label><input id="gia" name="gia" type="number" min="0" step="1000" value="{{ old('gia', isset($variant) ? (float) $variant->gia : '') }}" required class="input-field"></div>
    <div><label for="kich_thuoc" class="field-label">Kích thước</label><input id="kich_thuoc" name="kich_thuoc" value="{{ old('kich_thuoc', $variant->kich_thuoc ?? '') }}" maxlength="30" class="input-field" placeholder="Ví dụ: M, 42, 5kg"></div>
    <div><label for="mau_sac" class="field-label">Màu sắc</label><input id="mau_sac" name="mau_sac" value="{{ old('mau_sac', $variant->mau_sac ?? '') }}" maxlength="50" class="input-field" placeholder="Ví dụ: Đen"></div>
    <div><label for="so_luong" class="field-label">Tồn kho</label><input id="so_luong" name="so_luong" type="number" min="0" value="{{ old('so_luong', $variant->so_luong ?? 0) }}" required class="input-field"></div>
</div>
<div class="mt-6 flex gap-3"><button class="btn-primary">{{ isset($variant) ? 'Lưu thay đổi' : 'Tạo biến thể' }}</button><a href="{{ route('admin.variants.index') }}" class="btn-outline">Hủy</a></div>
