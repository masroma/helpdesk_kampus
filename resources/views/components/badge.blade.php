@props(['color' => 'gray'])
@php
    [$text, $dot] = match ($color) {
        'blue' => ['bg-brand-50 text-brand-800', 'bg-brand-500'],
        'green' => ['bg-green-50 text-green-800', 'bg-green-600'],
        'amber' => ['bg-amber-50 text-amber-900', 'bg-amber-500'],
        'red' => ['bg-red-50 text-red-800', 'bg-red-600'],
        default => ['bg-slate-100 text-slate-700', 'bg-slate-500'],
    };
@endphp
<span {{ $attributes->class("inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium $text") }}><span class="size-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>{{ $slot }}</span>
