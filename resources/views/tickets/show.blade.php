@php
    use App\Enums\TicketPriority;
    use App\Enums\TicketStatus;

    $isReporter = $ticket->user_id === auth()->id();
    $isClosed = $ticket->status === TicketStatus::Ditutup;
@endphp

<x-layouts.app :title="$ticket->subject">
    <div class="mb-5 flex flex-wrap items-center gap-2 text-sm text-slate-500">
        <span class="font-medium tabular-nums text-slate-700">{{ $ticket->number }}</span>
        <x-ticket-status :value="$ticket->status->value" />
        <x-ticket-priority :value="$ticket->priority->value" />
        <a href="{{ route('tickets.index') }}" class="ml-auto rounded py-2 font-medium text-brand-700 hover:underline">Semua tiket</a>
    </div>

    @error('ticket')
        <x-alert type="error" class="mb-5">{{ $message }}</x-alert>
    @enderror

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_18rem] lg:grid-rows-[auto_1fr] lg:items-start">
        <div class="min-w-0 space-y-4 lg:col-start-1 lg:row-span-2 lg:row-start-1">
            <x-tickets.message :author="$ticket->reporter" :at="$ticket->created_at" :body="$ticket->description" />

            @foreach ($ticket->replies as $reply)
                <x-tickets.message :id="'balasan-'.$reply->id" :author="$reply->user" :at="$reply->created_at" :body="$reply->body" />
            @endforeach

            @if ($isClosed)
                <p class="rounded-xl bg-slate-50 px-4 py-4 text-sm text-slate-600">
                    Tiket ini sudah ditutup dan tidak bisa dibalas.
                    @if ($isReporter) Kalau masalahnya muncul lagi, buat tiket baru. @endif
                </p>
            @else
                <x-card>
                    <form method="POST" action="{{ route('tickets.reply', $ticket) }}" class="space-y-4">
                        @csrf
                        <x-textarea name="body" label="Balasan" rows="4" maxlength="10000" required
                            :hint="$isReporter && $ticket->status === TicketStatus::Selesai ? 'Masih bermasalah? Balasanmu akan membuka kembali tiket ini.' : null" />
                        @if ($isPetugas && $ticket->status->isAktif())
                            <x-checkbox name="wait_for_reporter" label="Tunggu balasan pelapor" />
                        @endif
                        <div class="flex justify-end">
                            <x-button type="submit" class="w-full sm:w-auto">Kirim balasan</x-button>
                        </div>
                    </form>
                </x-card>
            @endif
        </div>

            @if ($isPetugas || ($isReporter && $ticket->status === TicketStatus::Selesai))
                <x-card class="order-first lg:order-none lg:col-start-2">
                    <div class="grid gap-2">
                        @if ($isPetugas && $ticket->status->isAktif())
                            @if (! $ticket->assigned_to)
                                <form method="POST" action="{{ route('tickets.claim', $ticket) }}">
                                    @csrf
                                    <x-button type="submit" class="w-full">Ambil tiket</x-button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('tickets.resolve', $ticket) }}">
                                @csrf
                                <x-button type="submit" :variant="$ticket->assigned_to ? 'primary' : 'secondary'" class="w-full">Tandai selesai</x-button>
                            </form>
                        @elseif ($isPetugas)
                            <form method="POST" action="{{ route('tickets.reopen', $ticket) }}">
                                @csrf
                                <x-button type="submit" variant="secondary" class="w-full">Buka kembali</x-button>
                            </form>
                        @else
                            <p class="text-sm text-slate-600">Petugas menandai tiket ini selesai. Apakah masalahmu sudah beres?</p>
                            <form method="POST" action="{{ route('tickets.close', $ticket) }}">
                                @csrf
                                <x-button type="submit" class="w-full">Sudah beres, tutup tiket</x-button>
                            </form>
                        @endif
                    </div>
                </x-card>
            @endif

            <x-card title="Rincian" class="lg:col-start-2">
                <dl class="grid grid-cols-2 gap-4 text-sm lg:grid-cols-1">
                    <div>
                        <dt class="text-slate-500">Pelapor</dt>
                        <dd class="mt-0.5 break-words text-slate-900">{{ $ticket->reporter->name }}</dd>
                        @if ($isPetugas)
                            <dd class="text-slate-500">{{ collect([$ticket->reporter->role->label(), $ticket->reporter->nomor_induk, $ticket->reporter->unit])->filter()->join(' · ') }}</dd>
                        @endif
                    </div>
                    <div>
                        <dt class="text-slate-500">Ditangani oleh</dt>
                        <dd class="mt-0.5 break-words text-slate-900">{{ $ticket->assignee?->name ?? 'Belum diambil' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Kategori</dt>
                        <dd class="mt-0.5 text-slate-900">{{ $ticket->category->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Dibuat</dt>
                        <dd class="mt-0.5 text-slate-900">{{ $ticket->created_at->translatedFormat('j M Y, H.i') }}</dd>
                    </div>
                </dl>

                @if ($isPetugas)
                    <details class="mt-5 border-t border-slate-200 pt-4" @if ($errors->hasAny(['category_id', 'priority', 'assigned_to'])) open @endif>
                        <summary class="cursor-pointer text-sm font-medium text-slate-700">Ubah rincian</summary>
                        <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="mt-4 space-y-4">
                            @csrf
                            @method('PATCH')
                            <x-select name="category_id" label="Kategori" :options="$categories->union([$ticket->category_id => $ticket->category->name])" :selected="$ticket->category_id" required />
                            <x-select name="priority" label="Prioritas" :options="TicketPriority::options()" :selected="$ticket->priority->value" required />
                            <x-select name="assigned_to" label="Ditangani oleh" :options="$staff" :selected="$ticket->assigned_to" placeholder="Belum diambil" />
                            <x-button type="submit" variant="secondary" class="w-full">Simpan</x-button>
                        </form>
                    </details>
                @endif
            </x-card>
    </div>
</x-layouts.app>
