@props(['title', 'description' => null])
<div {{ $attributes->class('flex flex-col items-center px-6 py-12 text-center') }}>
    <x-icon name="inbox" class="size-8 text-slate-500" />
    <h3 class="mt-3 font-semibold text-slate-900">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-slate-600">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
