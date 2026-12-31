@props([
    'padding' => 'compact',
    'variant' => 'default',
])

@php
    $base = 'rounded-lg bg-white';

    $paddings = [
        'none' => '',
        'compact' => 'p-3',
        'normal' => 'p-4 sm:p-5',
    ];

    $variants = [
        'default' => 'border border-hikam-muted/10 shadow-sm shadow-hikam-primary/20',
        'dashed' => 'border border-dashed border-hikam-muted/30 shadow-none',
    ];

    $classes =
        $base .
        ' ' .
        ($paddings[$padding] ?? $paddings['compact']) .
        ' ' .
        ($variants[$variant] ?? $variants['default']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
