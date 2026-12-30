@props(['name', 'label', 'hint' => null, 'value' => null, 'required' => false, 'id' => $name, 'rows' => 5])
@php
    $describedBy = trim(($hint ? "$id-hint " : "").($errors->has($name) ? "$id-error" : "")) ?: null;
@endphp
<x-field :$name :$id :$label :$hint :$required>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) @if ($errors->has($name)) aria-invalid="true" @endif {{ $attributes->class('field')->merge(['aria-describedby' => $describedBy]) }}>{{ old($name, $value) }}</textarea>
</x-field>
