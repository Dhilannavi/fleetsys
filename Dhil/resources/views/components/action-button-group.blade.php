@props([
    'align' => 'end',
])

@php
    /*
     * Pembungkus tombol aksi tabel.
     * Digunakan agar jarak antartombol dan perataan kolom aksi tidak berubah-ubah.
     */
    $alignmentClasses = [
        'start' => 'justify-start',
        'center' => 'justify-center',
        'end' => 'justify-end',
    ];

    $classes = 'flex flex-wrap items-center gap-2 ' . ($alignmentClasses[$align] ?? $alignmentClasses['end']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
