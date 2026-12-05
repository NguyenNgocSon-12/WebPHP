@props(['name', 'label'])
<div x-data="{ visible: false }">
    <label for="account-{{ $name }}" class="field-label">{{ $label }}</label>
    <div class="relative">
        <input id="account-{{ $name }}" name="{{ $name }}" type="password" :type="visible ? 'text' : 'password'" autocomplete="new-password" required class="input-field pr-12">
        <button type="button" class="absolute top-1/2 right-1 inline-flex size-10 -translate-y-1/2 items-center justify-center" @click="visible = !visible" :aria-label="visible ? 'Ẩn {{ $label }}' : 'Hiện {{ $label }}'" :aria-pressed="visible" aria-controls="account-{{ $name }}">
            <i x-show="!visible" data-lucide="eye" class="size-5"></i>
            <i x-cloak x-show="visible" data-lucide="eye-off" class="size-5"></i>
        </button>
    </div>
    <x-input-error :name="$name" />
</div>
