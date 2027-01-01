@props(['name', 'label', 'id' => $name])
<label for="{{ $id }}" class="inline-flex min-h-11 items-center gap-2.5 text-sm text-slate-800">
    <input id="{{ $id }}" name="{{ $name }}" type="checkbox" value="1" @checked(old($name)) {{ $attributes->class('size-4 accent-brand-700') }}>
    {{ $label }}
</label>
