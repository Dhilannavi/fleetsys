@extends('layouts.app')
@section('header_title', 'Kelola Delivery Order')
@section('header_subtitle', 'Kelola dan pantau semua pengiriman')
@section('content')

{{-- ── Toolbar ─────────────────────────────────────────────────────── --}}
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <h2 class="text-lg font-semibold text-gray-900">Daftar Delivery Order</h2>

    <div class="flex flex-wrap items-center gap-2">

        {{-- ── SORT CONTROL (Independent – outside modal) ───────────── --}}
        <form method="GET" action="{{ route('delivery_orders.index') }}" id="sort-form" class="flex items-center gap-1">
            {{-- Preserve active filter params so sort doesn't reset them --}}
            @if(request('status'))      <input type="hidden" name="status"       value="{{ request('status') }}">      @endif
            @if(request('armada_id'))  <input type="hidden" name="armada_id"    value="{{ request('armada_id') }}">   @endif
            @if(request('driver_id'))  <input type="hidden" name="driver_id"    value="{{ request('driver_id') }}">   @endif
            @if(request('client_id'))  <input type="hidden" name="client_id"    value="{{ request('client_id') }}">   @endif
            @if(request('date_from'))  <input type="hidden" name="date_from"    value="{{ request('date_from') }}">   @endif
            @if(request('date_to'))    <input type="hidden" name="date_to"      value="{{ request('date_to') }}">     @endif
            @if(request('loading_area'))<input type="hidden" name="loading_area" value="{{ request('loading_area') }}">@endif
            @if(request('tujuan'))     <input type="hidden" name="tujuan"       value="{{ request('tujuan') }}">      @endif

            <label class="text-xs font-medium text-gray-500 whitespace-nowrap">Urut:</label>
            <select name="sort" id="sort-select"
                    onchange="document.getElementById('sort-form').submit()"
                    class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                <option value="desc" {{ request('sort', 'desc') == 'desc' ? 'selected' : '' }}>Terbaru dulu ↓</option>
                <option value="asc"  {{ request('sort') == 'asc' ? 'selected' : '' }}>Terlama dulu ↑</option>
            </select>
        </form>

        {{-- ── FILTER BUTTON (opens modal) ──────────────────────────── --}}
        @php
            $activeFilters = collect(['status','armada_id','driver_id','client_id','date_from','date_to','loading_area','tujuan'])->filter(fn($k) => request()->filled($k))->count();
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

        {{-- ── EXPORT CSV ────────────────────────────────────────────── --}}
        {{-- Tombol ekspor memakai komponen aksi agar bahasa dan bentuk tombol konsisten. --}}
        <x-action-button type="button" onclick="exportTableToCSV('do-table', 'delivery_orders.csv')" variant="success" icon="csv">
            Ekspor CSV
        </x-action-button>

        {{-- ── ADD BUTTON ────────────────────────────────────────────── --}}
        <x-action-button href="{{ route('delivery_orders.create') }}" variant="primary" icon="plus">
            Tambah Delivery Order
        </x-action-button>
    </div>
</div>

{{-- ── Active-filter summary pills ────────────────────────────────── --}}
@if($activeFilters > 0)
<div class="mb-4 flex flex-wrap gap-2 items-center text-sm">
    <span class="text-gray-500 text-xs font-medium">Filter aktif:</span>
    @if(request('status'))
    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-xs font-medium">
        Status: {{ request('status') }}
    </span>
    @endif
    @if(request('armada_id'))
    @php $sel = $armadas->firstWhere('id', request('armada_id')); @endphp
    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-xs font-medium">
        Armada: {{ $sel ? $sel->nomor_polisi : request('armada_id') }}
    </span>
    @endif
    @if(request('driver_id'))
    @php $sel = $drivers->firstWhere('id', request('driver_id')); @endphp
    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-xs font-medium">
        Driver: {{ $sel ? $sel->driver_name : request('driver_id') }}
    </span>
    @endif
    <a href="{{ route('delivery_orders.index', ['sort' => request('sort', 'desc')]) }}"
       class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 text-xs font-medium hover:bg-red-200 transition-colors">
        Bersihkan Filter
    </a>
</div>
@endif

{{-- ── Table ────────────────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table id="do-table" class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Pengiriman</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Klien</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontrak</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Driver</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Armada</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rute</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jarak</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Muatan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Uang Jalan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($items as $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ \Carbon\Carbon::parse($item->delivery_date)->format('d M Y') }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                        {{ $item->client ? $item->client->client_name : '-' }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $item->contract ? $item->contract->contract_number : '-' }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $item->driver ? $item->driver->driver_name : '-' }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $item->armada ? $item->armada->fleet_number : '-' }}
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-900">
                        <span class="text-gray-500 text-xs">{{ $item->loading_area }}</span>
                        <svg class="inline w-3 h-3 text-gray-400 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        <span class="font-medium">{{ $item->tujuan }}</span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ number_format($item->jarak, 1) }} km</td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                        <div class="text-xs text-gray-500">{{ number_format($item->beban_muatan, 0) }} kg</div>
                        <div class="text-xs text-gray-400">{{ number_format($item->jumlah_muatan, 0) }} unit</div>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                        Rp {{ number_format($item->uang_jalan, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-green-700">
                        Rp {{ number_format($item->income, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap">
                        @php
                            $status = $item->status;
                            $badgeClass = match($status) {
                                'Selesai'          => 'bg-green-100 text-green-800',
                                'Dalam Perjalanan' => 'bg-blue-100 text-blue-800',
                                'Pending'          => 'bg-yellow-100 text-yellow-800',
                                'Dibatalkan'       => 'bg-red-100 text-red-800',
                                default            => 'bg-gray-100 text-gray-800',
                            };
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">{{ $status }}</span>
                    </td>
                    <td class="px-4 py-4 whitespace-nowrap text-right text-sm font-medium">
                        {{-- Tombol aksi memakai komponen bersama agar tampilan dan bahasa tetap konsisten. --}}
                        <x-action-button-group>
                        <x-action-button href="{{ route('delivery_orders.edit', $item->id) }}" variant="primary" icon="edit">Ubah</x-action-button>
                        @if(Auth::check() && strtolower(Auth::user()->role->role_name ?? '') === 'admin')
                        <form action="{{ route('delivery_orders.destroy', $item->id) }}" method="POST" class="delete-form">
                            @csrf @method('DELETE')
                            <x-action-button type="submit" variant="danger" icon="delete">Hapus</x-action-button>
                        </form>
                        @endif
                        </x-action-button-group>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" class="px-4 py-12 text-center text-sm text-gray-400">
                        <svg class="mx-auto w-10 h-10 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Belum ada data delivery order.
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
                <h3 id="filter-modal-title" class="text-lg font-semibold text-gray-900">Filter Delivery Order</h3>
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
        <form id="filter-form" method="GET" action="{{ route('delivery_orders.index') }}">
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

                {{-- Filter berdasarkan klien. --}}
                <div>
                    <label for="filter-client" class="block text-sm font-semibold text-gray-700 mb-1.5">Klien</label>
                    <select id="filter-client" name="client_id"
                            class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                        <option value="">— Semua Klien —</option>
                        @foreach($clients as $c)
                        <option value="{{ $c->id }}" {{ request('client_id') == $c->id ? 'selected' : '' }}>{{ $c->client_name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter by Armada --}}
                <div>
                    <label for="filter-armada" class="block text-sm font-semibold text-gray-700 mb-1.5">Armada</label>
                    <select id="filter-armada" name="armada_id"
                            class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">— Semua Armada —</option>
                        @foreach($armadas as $a)
                        <option value="{{ $a->id }}" {{ request('armada_id') == $a->id ? 'selected' : '' }}>
                            {{ $a->fleet_number }} — {{ $a->nomor_polisi }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter by Driver --}}
                <div>
                    <label for="filter-driver" class="block text-sm font-semibold text-gray-700 mb-1.5">Driver</label>
                    <select id="filter-driver" name="driver_id"
                            class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">— Semua Driver —</option>
                        @foreach($drivers as $d)
                        <option value="{{ $d->id }}" {{ request('driver_id') == $d->id ? 'selected' : '' }}>
                            {{ $d->driver_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter by Status --}}
                <div>
                    <label for="filter-status" class="block text-sm font-semibold text-gray-700 mb-1.5">Status</label>
                    <select id="filter-status" name="status"
                            class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">— Semua Status —</option>
                        @foreach(['Selesai','Dalam Perjalanan','Pending','Dibatalkan'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter berdasarkan area muat. --}}
                <div>
                    <label for="filter-loading" class="block text-sm font-semibold text-gray-700 mb-1.5">Area Muat (Asal)</label>
                    <input type="text" id="filter-loading" name="loading_area" value="{{ request('loading_area') }}"
                           placeholder="Cari asal pengiriman..."
                           class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

                {{-- Filter by Tujuan --}}
                <div>
                    <label for="filter-tujuan" class="block text-sm font-semibold text-gray-700 mb-1.5">Tujuan (Destinasi)</label>
                    <input type="text" id="filter-tujuan" name="tujuan" value="{{ request('tujuan') }}"
                           placeholder="Cari tujuan pengiriman..."
                           class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                </div>

            </div>

            {{-- Modal Footer --}}
            <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between gap-3">
                {{-- Tombol reset menghapus semua filter aktif dan kembali ke daftar awal. --}}
                <a href="{{ route('delivery_orders.index', ['sort' => request('sort', 'desc')]) }}"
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

{{-- ── JavaScript ─────────────────────────────────────────────────── --}}
<script>
(function () {
    'use strict';

    /* ── Filter Modal ──────────────────────────────────────────────── */
    const modal       = document.getElementById('filter-modal');
    const btnOpen     = document.getElementById('btn-open-filter');
    const btnClose    = document.getElementById('btn-close-filter');
    const btnCancel   = document.getElementById('btn-cancel-filter');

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

/* ── CSV Export (Raw Numbers) ──────────────────────────────────────── */
/**
 * Exports the HTML table to CSV, stripping display formatting:
 *   - "Rp 12.000.000,00"  → 12000000
 *   - "1200,00 KM"        → 1200
 * The HTML table view is unchanged; only the downloaded CSV is raw.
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
