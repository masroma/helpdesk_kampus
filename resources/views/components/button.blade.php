@props(['variant' => 'primary', 'href' => null, 'type' => 'submit'])
@php
    $classes = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition-colors disabled:opacity-50 sm:min-h-10 '.match ($variant) {
        'secondary' => 'border border-slate-300 bg-white text-slate-800 hover:bg-slate-50',
        'ghost' => 'text-brand-700 hover:bg-brand-50',
        'danger' => 'bg-red-700 text-white hover:bg-red-800',
        default => 'bg-brand-700 text-white hover:bg-brand-800',
    };
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
