@props(['name', 'label', 'hint' => null, 'type' => 'text', 'value' => null, 'required' => false, 'id' => $name])
@php
    $describedBy = trim(($hint ? "$id-hint " : "").($errors->has($name) ? "$id-error" : "")) ?: null;
@endphp
<x-field :$name :$id :$label :$hint :$required>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'password') value="{{ old($name, $value) }}" @endif @required($required) @if ($errors->has($name)) aria-invalid="true" @endif {{ $attributes->class('field')->merge(['aria-describedby' => $describedBy]) }}>
</x-field>
