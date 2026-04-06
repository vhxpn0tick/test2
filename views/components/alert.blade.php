@props(['type' => 'warning', 'title' => null, 'link' => null, 'linkText' => null])

@php
    $colors = [
        'warning' => 'bg-warning/20 text-warning border-warning',
        'success' => 'bg-success/20 text-success border-success',
        'error' => 'bg-error/20 text-error border-error',
        'info' => 'bg-info/20 text-info border-info',
    ];
    $colorClass = $colors[$type] ?? $colors['warning'];
    
    $icons = [
        'warning' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />',
        'success' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />',
        'error' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />',
        'info' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />',
    ];
    $iconSvg = $icons[$type] ?? $icons['warning'];
    
    $hoverClass = [
        'warning' => 'hover:text-warning/80',
        'success' => 'hover:text-success/80',
        'error' => 'hover:text-error/80',
        'info' => 'hover:text-info/80',
    ];
    $linkHoverClass = $hoverClass[$type] ?? $hoverClass['warning'];
@endphp

<div class="{{ $colorClass }} border p-4 rounded-[var(--card-radius)]">
    <div class="flex items-start gap-3">
        <svg class="size-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            {!! $iconSvg !!}
        </svg>
        <div>
            @if($title)
                <p class="font-medium">{{ $title }}</p>
            @endif
            @if($slot->isNotEmpty())
                <div class="{{ $title ? 'mt-1' : '' }}">{{ $slot }}</div>
            @endif
            @if($link && $linkText)
                <a href="{{ $link }}" class="text-sm underline {{ $linkHoverClass }} underline-offset-2 mt-1 inline-block">
                    {{ $linkText }}
                </a>
            @endif
        </div>
    </div>
</div>
