@props(['name', 'id', 'label', 'hint' => null, 'required' => false])
<div>
    <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-slate-800">{{ $label }}@unless ($required)<span class="font-normal text-slate-600"> (opsional)</span>@endunless</label>
    {{ $slot }}
    @if ($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-sm text-slate-600">{{ $hint }}</p>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>
    @enderror
</div>
