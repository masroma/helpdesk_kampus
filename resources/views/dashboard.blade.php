{{--
    $stats: larik label => jumlah tiket.
    $recentTickets: daftar berisi number, subject, status, updated_at (Carbon), url.
    Keduanya boleh kosong selama alur tiket belum tersambung.
--}}
@php
    $stats ??= ['Baru' => 0, 'Diproses' => 0, 'Menunggu balasan' => 0, 'Selesai' => 0];
    $recentTickets ??= [];
    $user = auth()->user();
    $name = $user?->name;
    $canCreate = Route::has('tickets.create') && ! ($user && method_exists($user, 'isPetugas') && $user->isPetugas());
@endphp
<x-layouts.app :title="$name ? 'Halo, '.Str::before($name, ' ') : 'Beranda'">
    @if ($canCreate)
        <x-slot:actions>
            <x-button :href="route('tickets.create')"><x-icon name="plus" />Buat tiket</x-button>
        </x-slot:actions>
    @endif

    <dl class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach ($stats as $label => $total)
            <div class="flex flex-col rounded-xl border border-slate-200 p-4 sm:p-5">
                <dt class="text-sm text-slate-600">{{ $label }}</dt>
                <dd class="mt-auto pt-1 text-3xl font-semibold text-slate-900">{{ $total }}</dd>
            </div>
        @endforeach
    </dl>

    <x-card title="Tiket terbaru" flush class="mt-6">
        @if (count($recentTickets) && Route::has('tickets.index'))
            <x-slot:actions>
                <a href="{{ route('tickets.index') }}" class="text-sm font-medium text-brand-700 hover:underline">Lihat semua</a>
            </x-slot:actions>
        @endif

        @if (count($recentTickets))
            <ul class="divide-y divide-slate-200">
                @foreach ($recentTickets as $ticket)
                    <li>
                        <a href="{{ data_get($ticket, 'url') }}" class="grid gap-x-6 gap-y-2 px-4 py-4 hover:bg-slate-50 sm:grid-cols-[1fr_10rem_8rem] sm:items-center sm:px-5">
                            <span class="min-w-0">
                                <span class="block font-medium text-slate-900 sm:truncate">{{ data_get($ticket, 'subject') }}</span>
                                <span class="text-sm text-slate-600">{{ data_get($ticket, 'number') }}</span>
                            </span>
                            <span class="flex items-center justify-between sm:contents">
                                <span class="flex"><x-ticket-status :value="data_get($ticket, 'status')" /></span>
                                <span class="text-sm text-slate-600 sm:text-right">{{ data_get($ticket, 'updated_at')?->locale('id')->diffForHumans() }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <x-empty-state title="Belum ada tiket" description="Tiket akan muncul di sini beserta statusnya." />
        @endif
    </x-card>
</x-layouts.app>
