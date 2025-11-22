@props(['type' => 'info'])

@php
    $classes = 'px-4 py-3 rounded-md text-sm';
    if ($type === 'success') $classes .= ' bg-green-50 text-green-800 border border-green-100';
    elseif ($type === 'error') $classes .= ' bg-red-50 text-red-800 border border-red-100';
    else $classes .= ' bg-blue-50 text-blue-800 border border-blue-100';
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
