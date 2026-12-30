<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white p-6 text-slate-900">
    <main class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-semibold">Halo, {{ auth()->user()->name }}</h1>
        <p class="mt-1 text-slate-600">{{ auth()->user()->role->label() }}@if (auth()->user()->unit), {{ auth()->user()->unit }}@endif</p>

        <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf
            <button class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-medium hover:bg-slate-50">Keluar</button>
        </form>
    </main>
</body>
</html>
