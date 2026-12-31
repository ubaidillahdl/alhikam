@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    'iconPosition' => 'left',
])

@php
    $hasIcon = isset($icon);
    $base =
        'inline-flex items-center justify-center gap-1 rounded-lg text-sm font-medium transition-colors cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-hikam-primary disabled:opacity-50 disabled:pointer-events-none';

    $padding = match (true) {
        $hasIcon && $iconPosition === 'left' => 'py-1.5 ps-1.5 pe-2.5',
        $hasIcon && $iconPosition === 'right' => 'py-1.5 ps-2.5 pe-1.5',
        default => 'px-2.5 py-1.5',
    };

    $variants = [
        'primary' => 'bg-hikam-primary text-white hover:bg-hikam-muted',
        'secondary' => 'border border-hikam-primary/30 bg-white text-hikam-primary hover:bg-hikam-primary/5',
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
    ];

    $classes = $base . ' ' . $padding . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($hasIcon)
            <span class="shrink-0 {{ $iconPosition === 'right' ? 'order-2' : '' }}">
                {{ $icon }}
            </span>
        @endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($hasIcon)
            <span class="shrink-0 {{ $iconPosition === 'right' ? 'order-2' : '' }}">
                {{ $icon }}
            </span>
        @endif
        <span>{{ $slot }}</span>
    </button>
@endif
