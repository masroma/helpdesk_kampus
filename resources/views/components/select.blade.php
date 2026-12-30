{{-- options: larik nilai => label. selected: nilai yang terpilih --}}
@props(['name', 'label', 'options' => [], 'placeholder' => null, 'hint' => null, 'selected' => null, 'required' => false, 'id' => $name])
@php
    $describedBy = trim(($hint ? "$id-hint " : "").($errors->has($name) ? "$id-error" : "")) ?: null;
@endphp
<x-field :$name :$id :$label :$hint :$required>
    <select id="{{ $id }}" name="{{ $name }}" @required($required) @if ($errors->has($name)) aria-invalid="true" @endif {{ $attributes->class('field')->merge(['aria-describedby' => $describedBy]) }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $key => $text)
            <option value="{{ $key }}" @selected((string) old($name, $selected) === (string) $key)>{{ $text }}</option>
        @endforeach
    </select>
</x-field>
