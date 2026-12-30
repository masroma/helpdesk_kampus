<x-layouts.app title="Komponen">
    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Tombol">
            <div class="flex flex-wrap gap-3">
                <x-button type="button">Kirim tiket</x-button>
                <x-button type="button" variant="secondary">Batal</x-button>
                <x-button type="button" variant="ghost">Lihat semua</x-button>
                <x-button type="button" variant="danger">Hapus</x-button>
            </div>
        </x-card>
        <x-card title="Status dan prioritas">
            <div class="flex flex-wrap gap-2">
                @foreach (['baru', 'diproses', 'menunggu', 'selesai', 'ditutup'] as $status)
                    <x-ticket-status :value="$status" />
                @endforeach
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach (['rendah', 'sedang', 'tinggi', 'mendesak'] as $priority)
                    <x-ticket-priority :value="$priority" />
                @endforeach
            </div>
        </x-card>
        <x-card title="Formulir">
            <div class="space-y-5">
                <x-input name="subject" label="Judul" required placeholder="Contoh: Wi-Fi lantai 2 terputus" />
                <x-select name="category" label="Kategori" required placeholder="Pilih kategori" :options="['a' => 'Contoh A', 'b' => 'Contoh B']" />
                <x-textarea name="body" label="Keterangan" hint="Sebutkan lokasi dan waktunya." />
            </div>
        </x-card>
        <x-card title="Pesan">
            <div class="space-y-3">
                <x-alert>Tiketmu sedang ditinjau.</x-alert>
                <x-alert type="success">Tiket berhasil dikirim.</x-alert>
                <x-alert type="error">Tiket gagal dikirim. Coba lagi.</x-alert>
            </div>
            <x-empty-state title="Belum ada tiket" description="Tiket yang kamu buat akan muncul di sini." />
        </x-card>
    </div>
</x-layouts.app>
