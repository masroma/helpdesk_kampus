<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-white text-slate-800 antialiased">
    <main class="mx-auto flex min-h-dvh max-w-2xl flex-col items-center justify-center px-6 py-12 text-center">
        <p class="text-sm font-medium text-slate-500">Universitas Paramadina</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900 sm:text-5xl">Helpdesk Kampus</h1>
        <p class="mt-4 text-base text-slate-600 sm:text-lg">Layanan bantuan internal untuk pegawai dan mahasiswa.</p>
        <a href="{{ route('login') }}" class="mt-8 rounded-lg bg-blue-900 px-6 py-3 font-medium text-white hover:bg-blue-800">Masuk</a>
    </main>
</body>
</html>
