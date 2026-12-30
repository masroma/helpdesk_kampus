@props(['author', 'at', 'body'])

<article {{ $attributes->class([
    'scroll-mt-24 rounded-xl border px-4 py-4 sm:px-5',
    'border-brand-100 bg-brand-50' => $author->isPetugas(),
    'border-slate-200 bg-white' => ! $author->isPetugas(),
]) }}>
    <header class="flex flex-wrap items-baseline justify-between gap-x-3 text-sm">
        <p class="font-medium text-slate-900">
            {{ $author->name }}
            @if ($author->isPetugas())
                <span class="font-normal text-brand-700">Petugas</span>
            @endif
        </p>
        <time datetime="{{ $at->toIso8601String() }}" class="text-slate-500">{{ $at->translatedFormat('j M Y, H.i') }}</time>
    </header>
    {{-- Isi ditulis pengguna: selalu di-escape, baris baru dijaga lewat CSS. --}}
    <div class="mt-2 whitespace-pre-line break-words text-slate-700">{{ $body }}</div>
</article>
