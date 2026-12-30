{{-- Simpan logo resmi di public/images/logo-paramadina.svg (atau .png). Kotak sementara akan hilang sendiri. --}}
@php
    $file = collect(['svg', 'png'])->map(fn ($ext) => "images/logo-paramadina.$ext")->first(fn ($path) => is_file(public_path($path)));
@endphp
<div {{ $attributes->class('flex items-center gap-3') }}>
    @if ($file)
        <img src="{{ asset($file) }}" alt="Universitas Paramadina" class="h-10 w-auto">
        <span class="border-l border-slate-200 pl-3 text-sm font-semibold text-slate-900">Helpdesk</span>
    @else
        <span class="grid h-10 w-14 shrink-0 place-items-center rounded border border-dashed border-slate-400 text-center text-[10px] leading-tight text-slate-600" title="Tempat sementara, menunggu file logo resmi">Logo<br>sementara</span>
        <span class="leading-tight">
            <span class="block text-sm font-semibold text-slate-900">Helpdesk</span>
            <span class="block text-xs text-slate-600">Universitas Paramadina</span>
        </span>
    @endif
</div>
