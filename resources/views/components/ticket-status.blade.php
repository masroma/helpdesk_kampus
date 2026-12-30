@props(['value'])
@php
    [$label, $color] = match ($value) {
        'baru' => ['Baru', 'blue'],
        'diproses' => ['Diproses', 'amber'],
        'menunggu' => ['Menunggu balasan', 'red'],
        'selesai' => ['Selesai', 'green'],
        'ditutup' => ['Ditutup', 'gray'],
        default => [ucfirst($value), 'gray'],
    };
@endphp
<x-badge :color="$color" {{ $attributes }}>{{ $label }}</x-badge>
