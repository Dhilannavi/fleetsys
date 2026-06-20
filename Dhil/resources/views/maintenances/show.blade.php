@extends('layouts.app')
@section('header_title', 'Detail Maintenance')
@section('header_subtitle')Detail maintenance untuk armada {{ $armada->nomor_polisi }}@endsection
@section('content')

{{-- ── Back Button ──────────────────────────────────────────────────── --}}
<a href="{{ route('maintenances.index') }}"
   class="inline-flex items-center gap-2 text-gray-600 hover:text-gray-900 mb-6 text-sm font-medium">
    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
    </svg>
    Kembali ke Daftar Kendaraan
</a>

@if(session('success'))
<div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm flex items-center gap-2">
    <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
    </svg>
    {{ session('success') }}
</div>
@endif

{{-- ── Vehicle Information Card ─────────────────────────────────────── --}}
<div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="font-semibold text-gray-900">Informasi Kendaraan</h2>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Fleet Number</p>
                <p class="text-sm font-medium text-gray-900">{{ $armada->fleet_number }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nomor Polisi</p>
                <p class="text-sm font-medium text-gray-900 font-mono">{{ $armada->nomor_polisi }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tipe Kendaraan</p>
                <p class="text-sm font-medium text-gray-900">{{ $armada->tipe_kendaraan }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Merk Kendaraan</p>
                <p class="text-sm font-medium text-gray-900">{{ $armada->merk_kendaraan }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tahun</p>
                <p class="text-sm font-medium text-gray-900">{{ $armada->tahun ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nomor Mesin</p>
                <p class="text-sm font-medium text-gray-900 font-mono">{{ $armada->no_mesin }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Nomor Rangka</p>
                <p class="text-sm font-medium text-gray-900 font-mono">{{ $armada->no_rangka ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Status Armada</p>
                @php
                    $statusColor = match($armada->status_armada) {
                        'aktif'       => 'bg-green-100 text-green-700',
                        'maintenance' => 'bg-orange-100 text-orange-700',
                        'tidak aktif' => 'bg-gray-100 text-gray-700',
                        default       => 'bg-gray-100 text-gray-700',
                    };
                @endphp
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                    {{ ucfirst($armada->status_armada) }}
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Daftar catatan maintenance untuk armada terpilih. --}}
<div class="bg-white rounded-lg shadow-sm border border-gray-200">

    {{-- Section Header --}}
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-gray-900">Riwayat Maintenance</h2>
            <p class="text-sm text-gray-500 mt-1">Total {{ $maintenances->count() }} catatan maintenance</p>
        </div>
        <x-action-button href="{{ route('maintenances.create', ['armada_id' => $armada->id]) }}" variant="primary" icon="plus">
            Tambah Maintenance
        </x-action-button>
    </div>

    {{-- Toolbar untuk urutan data, filter, dan ekspor CSV. --}}
    <div class="px-6 py-3 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center gap-3">

        {{-- SORT CONTROL (Independent – outside modal) --}}
        <form method="GET" action="{{ route('maintenances.armada', $armada->id) }}" id="sort-form" class="flex items-center gap-1">
            {{-- Preserve active filter params so sort doesn't reset them --}}
            @if(request('date_from'))         <input type="hidden" name="date_from"           value="{{ request('date_from') }}">         @endif
            @if(request('date_to'))           <input type="hidden" name="date_to"             value="{{ request('date_to') }}">           @endif
            @if(request('maintenance_type_id'))<input type="hidden" name="maintenance_type_id" value="{{ request('maintenance_type_id') }}">@endif

            <label class="text-xs font-medium text-gray-500 whitespace-nowrap">Urut:</label>
            <select name="sort" id="sort-select"
                    onchange="document.getElementById('sort-form').submit()"
                    class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                <option value="desc" {{ request('sort', 'desc') == 'desc' ? 'selected' : '' }}>Terbaru dulu ↓</option>
                <option value="asc"  {{ request('sort') == 'asc'  ? 'selected' : '' }}>Terlama dulu ↑</option>
            </select>
        </form>

        {{-- FILTER BUTTON (opens modal) --}}
        @php
            $activeFilters = collect(['date_from','date_to','maintenance_type_id'])->filter(fn($k) => request()->filled($k))->count();
        @endphp
        <button id="btn-open-filter"
                class="relative inline-flex items-center gap-2 px-4 py-2 text-sm font-medium border border-gray-300 rounded-lg bg-white hover:bg-gray-50 text-gray-700 transition-colors shadow-sm">
            <svg class="w-4 h-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
            </svg>
            Filter
            @if($activeFilters > 0)
            <span class="absolute -top-1.5 -right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-blue-600 text-white text-[10px] font-bold leading-none">
                {{ $activeFilters }}
            </span>
            @endif
        </button>

        {{-- Active filter pills --}}
        @if($activeFilters > 0)
        <div class="flex flex-wrap gap-1.5 items-center">
            @if(request('date_from') || request('date_to'))
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-xs font-medium">
                Tanggal: {{ request('date_from') ?? '…' }} s/d {{ request('date_to') ?? '…' }}
            </span>
            @endif
            @if(request('maintenance_type_id'))
            @php $selType = $maintenanceTypes->firstWhere('id', request('maintenance_type_id')); @endphp
            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-xs font-medium">
                Tipe: {{ $selType ? $selType->maintype_name : request('maintenance_type_id') }}
            </span>
            @endif
            <a href="{{ route('maintenances.armada', [$armada->id, 'sort' => request('sort', 'desc')]) }}"
               class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 text-xs font-medium hover:bg-red-200 transition-colors">
                Bersihkan
            </a>
        </div>
        @endif

        {{-- Tombol ekspor CSV untuk riwayat maintenance armada ini. --}}
        <x-action-button class="ml-auto" type="button" onclick="exportTableToCSV('maintenance-detail-table', 'maintenance_{{ $armada->fleet_number }}.csv')" variant="success" icon="csv">
            Ekspor CSV
        </x-action-button>
    </div>

    {{-- Maintenance Table ────────────────────────────────────────────── --}}
    <div class="overflow-x-auto">
        <table id="maintenance-detail-table" class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tipe Maintenance</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Odometer</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Biaya</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Deskripsi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($maintenances as $item)
                @php
                    $typeName = $item->maintenanceType ? $item->maintenanceType->maintype_name : '-';
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($item->maintenance_date)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        {{-- Uniform blue badge for all maintenance types --}}
                        <span class="bg-blue-100 text-blue-800 rounded-full px-3 py-1 text-xs font-medium">
                            {{ $typeName }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                        {{ number_format($item->odometer, 0, ',', '.') }} km
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                        Rp {{ number_format($item->biaya_maintenance, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 max-w-xs">
                        {{ $item->maintenance_description ?? '-' }}
                    </td>
                    <td class="px-6 py-4">
                        {{-- Tombol aksi memakai komponen bersama agar tampilan dan bahasa tetap konsisten. --}}
                        <x-action-button-group align="start">
                            <x-action-button href="{{ route('maintenances.edit', $item->id) }}" variant="primary" icon="edit">Ubah</x-action-button>
                            <form action="{{ route('maintenances.destroy', $item->id) }}" method="POST" class="delete-form">
                                @csrf @method('DELETE')
                                <x-action-button type="submit" variant="danger" icon="delete">Hapus</x-action-button>
                            </form>
                        </x-action-button-group>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-400">
                        Belum ada data maintenance untuk kendaraan ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ════════════════════════════════════════════════════════════════
     FILTER MODAL
════════════════════════════════════════════════════════════════════ --}}
<div id="filter-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm p-4"
     role="dialog" aria-modal="true" aria-labelledby="filter-modal-title">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md flex flex-col">

        {{-- Modal Header --}}
        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200">
            <div>
                <h3 id="filter-modal-title" class="text-lg font-semibold text-gray-900">Filter Riwayat Maintenance</h3>
                <p class="text-xs text-gray-500 mt-0.5">Pilih kombinasi filter, lalu klik Terapkan.</p>
            </div>
            <button id="btn-close-filter"
                    class="text-gray-400 hover:text-gray-600 transition-colors p-1 rounded-md hover:bg-gray-100"
                    aria-label="Tutup modal">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <form id="filter-form" method="GET" action="{{ route('maintenances.armada', $armada->id) }}">
            {{-- Preserve sort value across filter submissions --}}
            <input type="hidden" name="sort" value="{{ request('sort', 'desc') }}">

            <div class="px-6 py-5 space-y-4">

                {{-- Filter by Date Range --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="filter-date-from" class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal Dari</label>
                        <input type="date" id="filter-date-from" name="date_from" value="{{ request('date_from') }}"
                               class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>
                    <div>
                        <label for="filter-date-to" class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal Sampai</label>
                        <input type="date" id="filter-date-to" name="date_to" value="{{ request('date_to') }}"
                               class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                    </div>
                </div>

                {{-- Filter by Maintenance Type --}}
                <div>
                    <label for="filter-type" class="block text-sm font-semibold text-gray-700 mb-1.5">Tipe Maintenance</label>
                    <select id="filter-type" name="maintenance_type_id"
                            class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="">— Semua Tipe —</option>
                        @foreach($maintenanceTypes as $mt)
                        <option value="{{ $mt->id }}" {{ request('maintenance_type_id') == $mt->id ? 'selected' : '' }}>
                            {{ $mt->maintype_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

            </div>

            {{-- Modal Footer --}}
            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between gap-3">
                {{-- Tombol reset menghapus filter aktif dan kembali ke daftar awal. --}}
                <a href="{{ route('maintenances.armada', [$armada->id, 'sort' => request('sort', 'desc')]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-red-600 bg-red-50
                          hover:bg-red-100 rounded-lg border border-red-200 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Reset Filter
                </a>

                <div class="flex gap-3">
                    <button type="button" id="btn-cancel-filter"
                            class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors shadow-sm">
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ── JavaScript ──────────────────────────────────────────────────── --}}
<script>
(function () {
    'use strict';

    /* ── Filter Modal ──────────────────────────────────────────────── */
    const modal     = document.getElementById('filter-modal');
    const btnOpen   = document.getElementById('btn-open-filter');
    const btnClose  = document.getElementById('btn-close-filter');
    const btnCancel = document.getElementById('btn-cancel-filter');

    function openModal()  { modal.classList.remove('hidden'); modal.classList.add('flex'); }
    function closeModal() { modal.classList.remove('flex');   modal.classList.add('hidden'); }

    btnOpen.addEventListener('click', openModal);
    btnClose.addEventListener('click', closeModal);
    btnCancel.addEventListener('click', closeModal);

    /* Close on backdrop click */
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });

    /* Close on Escape */
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });
})();

/**
 * exportTableToCSV
 * Exports an HTML table to a downloadable CSV file.
 * Strips currency formatting (Rp, dots) and unit suffixes (km, KM)
 * so the downloaded file contains raw numbers, while the HTML view
 * remains formatted.
 */
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const rows = table.querySelectorAll('thead tr, tbody tr');
    const csvData = [];

    rows.forEach(function (row) {
        const firstCell = row.querySelector('td[colspan], th[colspan]');
        if (firstCell) return; // skip empty-state rows

        const cols = row.querySelectorAll('th, td');
        const rowData = [];
        const lastIndex = cols.length - 1;
        cols.forEach(function (col, idx) {
            if (idx === lastIndex) return; // lewati kolom Aksi
            let text = col.innerText.replace(/\s+/g, ' ').trim();

            // Conditionally strip formatting — only on currency / distance cells.
            // Do NOT strip dots globally: that corrupts plain decimal values.
            if (text.includes('Rp') || text.toLowerCase().includes('km')) {
                text = text
                    .replace(/Rp\s?/ig, '')   // Remove "Rp" prefix
                    .replace(/km/ig, '')       // Remove "km" suffix
                    .replace(/\./g, '')        // Remove thousands-separator dots
                    .replace(/,\d+/g, '')      // Remove comma + any trailing decimals (,0 / ,00 / etc.)
                    .trim();
            }

            if (text.includes(',') || text.includes('"') || text.includes('\n')) {
                text = '"' + text.replace(/"/g, '""') + '"';
            }
            rowData.push(text);
        });
        if (rowData.length > 0) csvData.push(rowData.join(','));
    });

    const csvString = csvData.join('\n');
    const blob = new Blob(['\uFEFF' + csvString], { type: 'text/csv;charset=utf-8;' });
    const url  = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}
</script>

@endsection
