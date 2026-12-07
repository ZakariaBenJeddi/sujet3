@props(['label', 'name'])

<label {{ $attributes->merge(['class' => 'field']) }}>
    <span>{{ $label }}</span>
    {{ $slot }}
    @error($name)
        <small class="field-error">{{ $message }}</small>
    @enderror
</label>
