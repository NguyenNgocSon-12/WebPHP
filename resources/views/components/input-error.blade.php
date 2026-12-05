@props(['name'])
@error($name)
    <p id="error-{{ $name }}" data-error-for="{{ $name }}" class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
@enderror
