<x-layouts.app title="Buat tiket">
    <div class="max-w-2xl">
        <x-card>
            <form method="POST" action="{{ route('tickets.store') }}" class="space-y-5">
                @csrf
                <x-input name="subject" label="Judul" placeholder="Contoh: Wi-Fi di perpustakaan tidak tersambung" maxlength="150" required />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-select name="category_id" label="Kategori" :options="$categories" placeholder="Pilih kategori" required />
                    <x-select name="priority" label="Prioritas" :options="App\Enums\TicketPriority::options()" selected="sedang" required />
                </div>
                <x-textarea name="description" label="Penjelasan" rows="7" hint="Tulis lokasi, waktu kejadian, dan pesan error jika ada." maxlength="10000" required />
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <x-button :href="route('tickets.index')" variant="ghost">Batal</x-button>
                    <x-button type="submit">Kirim tiket</x-button>
                </div>
            </form>
        </x-card>
    </div>
</x-layouts.app>
