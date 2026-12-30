@if ($paginator->hasPages())
    <nav aria-label="Halaman" class="flex items-center justify-between gap-3">
        @if ($paginator->onFirstPage())
            <span></span>
        @else
            <x-button :href="$paginator->previousPageUrl()" rel="prev" variant="secondary">Sebelumnya</x-button>
        @endif

        <p class="text-sm text-slate-600">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</p>

        @if ($paginator->hasMorePages())
            <x-button :href="$paginator->nextPageUrl()" rel="next" variant="secondary">Berikutnya</x-button>
        @else
            <span></span>
        @endif
    </nav>
@endif
