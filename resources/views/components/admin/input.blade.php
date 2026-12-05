@props(['name', 'label', 'value' => '', 'type' => 'text'])
@php($fieldValue = old($name, $value))
<div>
    <label for="account-{{ $name }}" class="field-label">{{ $label }}</label>
    <input id="account-{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ is_scalar($fieldValue) ? $fieldValue : '' }}" {{ $attributes->class(['input-field']) }} @error($name) aria-invalid="true" aria-describedby="error-{{ $name }}" @enderror>
    <x-input-error :name="$name" />
</div>
