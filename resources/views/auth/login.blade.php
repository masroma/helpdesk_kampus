<x-layouts.base title="Masuk">
    <div class="grid min-h-dvh lg:grid-cols-2">
        <main class="flex flex-col px-5 py-6 sm:px-10 lg:px-16">
            <x-logo />
            <div class="mx-auto w-full max-w-sm py-12 sm:my-auto">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Masuk ke Helpdesk</h1>
                <p class="mt-2 text-sm text-slate-600">Untuk pegawai dan mahasiswa Universitas Paramadina.</p>

                <form method="POST" action="{{ Route::has('login.store') ? route('login.store') : '#' }}" class="mt-8 space-y-5">
                    @csrf
                    <x-input name="login" label="Email, NIM, atau NIP" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" />
                    <x-input name="password" type="password" label="Kata sandi" required autocomplete="current-password" />
                    <x-checkbox name="remember" label="Tetap masuk di perangkat ini" />
                    <x-button class="w-full">Masuk</x-button>
                </form>
            </div>
        </main>

        <aside class="hidden items-center border-l border-slate-200 bg-brand-50 px-16 lg:flex">
            <div class="max-w-md">
                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-balance text-brand-900">Ada kendala di kampus? Sampaikan lewat satu tempat.</h2>
                <ol class="mt-10 space-y-6 text-slate-700">
                    @foreach (['Buat tiket' => 'Ceritakan kendalanya dengan singkat.', 'Pantau statusnya' => 'Lihat kapan tiketmu mulai ditangani.', 'Terima balasan' => 'Petugas menjawab langsung di tiketmu.'] as $step => $text)
                        <li class="flex gap-4">
                            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-white text-sm font-semibold text-brand-700" aria-hidden="true">{{ $loop->iteration }}</span>
                            <span><strong class="block font-semibold text-slate-900">{{ $step }}</strong>{{ $text }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </aside>
    </div>
</x-layouts.base>
