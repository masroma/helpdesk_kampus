@props(['title', 'actions' => null])
@php
    $user = auth()->user();
    $role = $user?->role?->label();
    // Petugas menangani tiket, bukan membuatnya.
    $isPetugas = $user && method_exists($user, 'isPetugas') && $user->isPetugas();
    $menu = collect([
        ['label' => 'Beranda', 'icon' => 'home', 'route' => 'dashboard'],
        ['label' => 'Tiket', 'icon' => 'ticket', 'route' => 'tickets.index'],
        ['label' => 'Buat tiket', 'icon' => 'plus', 'route' => 'tickets.create'],
    ])->reject(fn ($item) => $item['route'] === 'tickets.create' && $isPetugas)->map(fn ($item) => $item + [
        'url' => Route::has($item['route']) ? route($item['route']) : null,
        'active' => request()->routeIs($item['route'], 'pratinjau.'.$item['route']) || ($item['route'] === 'tickets.index' && request()->routeIs('tickets.show')),
    ]);
@endphp
<x-layouts.base :$title>
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Langsung ke isi</a>

    <header class="sticky top-0 z-20 border-b border-slate-200 bg-white">
        <div class="mx-auto flex h-16 max-w-6xl items-center gap-8 px-4 sm:px-6">
            <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/') }}" class="rounded"><x-logo /></a>

            <nav aria-label="Menu utama" class="hidden h-full items-stretch gap-1 md:flex">
                @foreach ($menu as $item)
                    <a @if ($item['url']) href="{{ $item['url'] }}" @else aria-disabled="true" title="Segera tersedia" @endif @if ($item['active']) aria-current="page" @endif
                        @class([
                            'flex items-center border-b-2 px-3 text-sm font-medium',
                            'border-brand-700 text-brand-800' => $item['active'],
                            'border-transparent text-slate-600 hover:text-slate-900' => ! $item['active'] && $item['url'],
                            'border-transparent text-slate-400' => ! $item['url'],
                        ])>{{ $item['label'] }}</a>
                @endforeach
            </nav>

            @if ($user)
                <details class="relative ml-auto">
                    <summary class="flex min-h-11 list-none items-center gap-3 rounded-lg px-2 hover:bg-slate-50">
                        <span class="hidden text-right leading-tight sm:block">
                            <span class="block text-sm font-medium text-slate-900">{{ $user->name }}</span>
                            <span class="block text-xs text-slate-600">{{ $role }}</span>
                        </span>
                        <span class="grid size-9 place-items-center rounded-full bg-brand-100 text-sm font-semibold text-brand-800" aria-hidden="true">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
                        <span class="sr-only">Buka menu akun</span>
                    </summary>
                    <div class="absolute right-0 mt-2 w-60 rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
                        <div class="border-b border-slate-200 px-3 pb-3 pt-2">
                            <p class="truncate text-sm font-medium text-slate-900">{{ $user->name }}</p>
                            <p class="text-xs text-slate-600">{{ collect([$role, $user->unit])->filter()->join(', ') }}</p>
                        </div>
                        <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}" class="pt-2">
                            @csrf
                            <button class="flex min-h-11 w-full items-center gap-2.5 rounded-lg px-3 text-sm font-medium text-slate-800 hover:bg-slate-50"><x-icon name="logout" />Keluar</button>
                        </form>
                    </div>
                </details>
            @endif
        </div>
    </header>

    <main id="konten" class="mx-auto max-w-6xl px-4 pb-28 pt-6 sm:px-6 md:pb-16 md:pt-10">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $title }}</h1>
            {{ $actions }}
        </div>
        @if (session('status'))
            <x-alert type="success" class="mb-6">{{ session('status') }}</x-alert>
        @endif
        {{ $slot }}
    </main>

    <nav aria-label="Menu utama" class="fixed inset-x-0 bottom-0 z-20 grid auto-cols-fr grid-flow-col border-t border-slate-200 bg-white pb-[env(safe-area-inset-bottom)] md:hidden">
        @foreach ($menu as $item)
            <a @if ($item['url']) href="{{ $item['url'] }}" @else aria-disabled="true" @endif @if ($item['active']) aria-current="page" @endif
                @class([
                    'flex h-16 flex-col items-center justify-center gap-1 text-xs font-medium',
                    'text-brand-700' => $item['active'],
                    'text-slate-600' => ! $item['active'] && $item['url'],
                    'text-slate-400' => ! $item['url'],
                ])><x-icon :name="$item['icon']" />{{ $item['label'] }}</a>
        @endforeach
    </nav>
</x-layouts.base>
