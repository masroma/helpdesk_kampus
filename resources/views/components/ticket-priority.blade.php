@props(['value'])
<x-badge :color="match ($value) { 'mendesak' => 'red', 'tinggi' => 'amber', default => 'gray' }" {{ $attributes }}>{{ ucfirst($value) }}</x-badge>
