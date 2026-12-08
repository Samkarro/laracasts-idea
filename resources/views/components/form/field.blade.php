@props(['label', 'name', 'type' => 'text'])
<div class="space-y-2">
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    <input type="text" class="input" id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>
</div>
