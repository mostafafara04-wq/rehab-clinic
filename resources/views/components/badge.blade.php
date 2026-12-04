@props(['type' => 'in'])
<span {{ $attributes->merge(['class' => 'b ' . $type]) }}>{{ $slot }}</span>
