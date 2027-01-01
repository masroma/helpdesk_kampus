@props(['title' => null, 'actions' => null, 'flush' => false])
<section {{ $attributes->class('rounded-xl border border-slate-200 bg-white') }}>
    @if ($title)
        <header class="flex items-center justify-between gap-4 border-b border-slate-200 px-4 py-3 sm:px-5">
            <h2 class="font-semibold text-slate-900">{{ $title }}</h2>
            {{ $actions }}
        </header>
    @endif
    <div @class(['p-4 sm:p-5' => ! $flush])>{{ $slot }}</div>
</section>
