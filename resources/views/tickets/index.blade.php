@php
    use App\Enums\TicketPriority;
    use App\Enums\TicketStatus;

    $isPetugas = auth()->user()->isPetugas();
    $query = array_filter($filters, fn ($value) => $value !== null && $value !== '');
    $tabs = [
        ...($isPetugas ? ['aktif' => 'Aktif', 'semua' => 'Semua'] : ['semua' => 'Semua', 'aktif' => 'Aktif']),
        ...array_combine(
            array_column(TicketStatus::cases(), 'value'),
            ['Baru', 'Diproses', 'Menunggu', 'Selesai', 'Ditutup'],
        ),
    ];
    $isFiltered = $filters['cari'] !== '' || $filters['prioritas'] || $filters['penanganan']
        || $filters['status'] !== ($isPetugas ? 'aktif' : 'semua');
@endphp

<x-layouts.app :title="$isPetugas ? 'Antrean tiket' : 'Tiket saya'">
    @can('create', App\Models\Ticket::class)
        <x-slot:actions>
            <x-button :href="route('tickets.create')">Buat tiket</x-button>
        </x-slot:actions>
    @endcan

    <nav aria-label="Saring status" class="-mx-4 mb-4 flex gap-1 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0">
        @foreach ($tabs as $value => $label)
            <a href="{{ route('tickets.index', ['status' => $value] + $query) }}"
               @if ($filters['status'] === $value) aria-current="page" @endif
               class="shrink-0 rounded-full px-3.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 aria-[current=page]:bg-brand-700 aria-[current=page]:text-white">{{ $label }}</a>
        @endforeach
    </nav>

    <form method="GET" action="{{ route('tickets.index') }}" class="mb-5 grid grid-cols-2 gap-3 sm:flex">
        <input type="hidden" name="status" value="{{ $filters['status'] }}">
        <input type="search" name="cari" value="{{ $filters['cari'] }}" maxlength="100" aria-label="Cari judul atau nomor tiket" placeholder="Cari judul atau nomor tiket" class="field col-span-2 sm:min-w-0 sm:flex-1">
        <select name="prioritas" aria-label="Prioritas" class="field sm:w-auto">
            <option value="">Semua prioritas</option>
            @foreach (TicketPriority::options() as $value => $label)
                <option value="{{ $value }}" @selected($filters['prioritas'] === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @if ($isPetugas)
            <select name="penanganan" aria-label="Penanganan" class="field sm:w-auto">
                <option value="">Semua petugas</option>
                <option value="saya" @selected($filters['penanganan'] === 'saya')>Saya tangani</option>
                <option value="belum" @selected($filters['penanganan'] === 'belum')>Belum diambil</option>
            </select>
        @endif
        <x-button variant="secondary" :class="$isPetugas ? 'col-span-2' : ''">Terapkan</x-button>
    </form>

    @if ($tickets->isEmpty())
        <x-card>
            <x-empty-state
                :title="$isFiltered ? 'Tidak ada tiket yang cocok' : ($isPetugas ? 'Antrean kosong' : 'Belum ada tiket')"
                :description="$isFiltered ? 'Coba ubah kata pencarian atau saringannya.' : ($isPetugas ? 'Tiket baru akan muncul di sini.' : 'Buat tiket saat kamu butuh bantuan. Statusnya bisa dipantau di sini.')" />
        </x-card>
    @else
        <ul class="divide-y divide-slate-200 overflow-hidden rounded-xl border border-slate-200 bg-white">
            @foreach ($tickets as $ticket)
                <li>
                    <a href="{{ route('tickets.show', $ticket) }}" class="flex flex-col gap-2 px-4 py-4 hover:bg-slate-50 sm:flex-row sm:items-center sm:justify-between sm:gap-6 sm:px-5">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $ticket->subject }}</p>
                            <p class="mt-1 text-sm text-slate-500">
                                <span class="tabular-nums">{{ $ticket->number }}</span>
                                · {{ $ticket->category->name }}
                                @if ($isPetugas)
                                    · {{ $ticket->reporter->name }}
                                @endif
                                @if ($ticket->replies_count)
                                    · {{ $ticket->replies_count }} balasan
                                @endif
                            </p>
                        </div>
                        <div class="flex shrink-0 flex-wrap items-center gap-2 sm:flex-col sm:items-end">
                            <span class="flex gap-2">
                                <x-ticket-priority :value="$ticket->priority->value" />
                                <x-ticket-status :value="$ticket->status->value" />
                            </span>
                            <span class="text-xs text-slate-500">
                                @if ($isPetugas)
                                    {{ $ticket->assignee?->name ?? 'Belum diambil' }} ·
                                @endif
                                <time datetime="{{ $ticket->last_activity_at->toIso8601String() }}">{{ $ticket->last_activity_at->diffForHumans(['options' => Carbon\Carbon::JUST_NOW]) }}</time>
                            </span>
                        </div>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="mt-5">{{ $tickets->links() }}</div>
    @endif
</x-layouts.app>
