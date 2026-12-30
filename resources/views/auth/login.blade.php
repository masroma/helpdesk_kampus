<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-white p-6 text-slate-900">
    <main class="w-full max-w-sm">
        <h1 class="text-2xl font-semibold">Masuk ke Helpdesk</h1>
        <p class="mt-1 text-sm text-slate-600">Untuk pegawai dan mahasiswa Universitas Paramadina.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
            @csrf
            <div>
                <label for="login" class="block text-sm font-medium">Email, NIM, atau NIP</label>
                <input id="login" name="login" value="{{ old('login') }}" required autofocus autocomplete="username"
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base">
                @error('login')
                    <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                    class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2.5 text-base">
                @error('password')
                    <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>
            <button class="w-full rounded-lg bg-blue-900 px-4 py-3 font-medium text-white hover:bg-blue-800">Masuk</button>
        </form>
    </main>
</body>
</html>
