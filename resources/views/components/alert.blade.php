@props(['type' => 'info'])
@php
    [$classes, $icon] = match ($type) {
        'success' => ['border-green-200 bg-green-50 text-green-900', 'check'],
        'error' => ['border-red-200 bg-red-50 text-red-900', 'warning'],
        default => ['border-brand-200 bg-brand-50 text-brand-900', 'info'],
    };
@endphp
<div role="{{ $type === 'error' ? 'alert' : 'status' }}" {{ $attributes->class("flex gap-3 rounded-lg border px-4 py-3 text-sm $classes") }}>
    <x-icon :name="$icon" />
    <div>{{ $slot }}</div>
</div>
