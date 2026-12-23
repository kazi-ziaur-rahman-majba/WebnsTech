@props(['name', 'size' => 18])
<svg {{ $attributes->class('wn-icon') }} width="{{ $size }}" height="{{ $size }}" aria-hidden="true" focusable="false">
    <use href="#wn-{{ $name }}"></use>
</svg>
