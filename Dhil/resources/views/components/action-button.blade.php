@props([
    'href' => null,
    'type' => 'button',
    'variant' => 'neutral',
    'icon' => null,
    'label' => null,
])

@php
    /*
     * Komponen ini menjadi standar tombol aksi tabel.
     * Tujuannya menjaga ukuran, warna, ikon, dan label tetap konsisten di seluruh halaman.
     */
    $baseClass = 'inline-flex h-9 min-w-[5.5rem] items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border px-3 text-sm font-medium leading-none transition-colors focus:outline-none focus:ring-2 focus:ring-offset-1 disabled:cursor-not-allowed disabled:opacity-60';

    $variantClasses = [
        'primary' => 'border-blue-200 bg-blue-50 text-blue-700 hover:bg-blue-100 focus:ring-blue-500',
        'success' => 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 focus:ring-emerald-500',
        'danger' => 'border-red-200 bg-red-50 text-red-700 hover:bg-red-100 focus:ring-red-500',
        'neutral' => 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50 focus:ring-gray-500',
    ];

    $icons = [
        'detail' => '<svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><circle cx="12" cy="12" r="3"/></svg>',
        'edit' => '<svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>',
        'csv' => '<svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 2v6h6"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 11v6"/><path stroke-linecap="round" stroke-linejoin="round" d="m9 14 3 3 3-3"/></svg>',
        'delete' => '<svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path stroke-linecap="round" stroke-linejoin="round" d="M19 6l-1 14H6L5 6m5 0V4h4v2"/></svg>',
        'plus' => '<svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>',
    ];

    $buttonText = $label ?? trim((string) $slot);
    $classes = $baseClass . ' ' . ($variantClasses[$variant] ?? $variantClasses['neutral']);
@endphp

@if($href)
    <a href="{{ $href }}" aria-label="{{ $buttonText }}" title="{{ $buttonText }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon && isset($icons[$icon]))
            {!! $icons[$icon] !!}
        @endif
        <span>{{ $buttonText }}</span>
    </a>
@else
    <button type="{{ $type }}" aria-label="{{ $buttonText }}" title="{{ $buttonText }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon && isset($icons[$icon]))
            {!! $icons[$icon] !!}
        @endif
        <span>{{ $buttonText }}</span>
    </button>
@endif
