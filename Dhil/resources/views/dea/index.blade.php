@extends('layouts.app')
@section('header_title', 'Analisis DEA')
@section('header_subtitle', 'Data Envelopment Analysis – Efisiensi Armada')
@section('content')

{{-- ════════════════════════════════════════════════════════════════
     PAGE WRAPPER  –  Two-column layout: sidebar | main
     The sidebar is collapsible via the "Toggle Filter" button.
═════════════════════════════════════════════════════════════════════ --}}
<div id="dea-layout" class="flex gap-5 items-start transition-all duration-300">

    {{-- ── FILTER SIDEBAR ─────────────────────────────────────────── --}}
    <aside id="filter-sidebar"
           class="w-80 shrink-0 bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden transition-all duration-300 ease-in-out">

        {{-- Sidebar Header --}}
        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 bg-gray-50">
            <span class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                </svg>
                Filter Armada
            </span>
        </div>

        {{-- Sidebar Body --}}
        <form id="dea-form" action="{{ route('dea.calculate') }}" method="POST" class="p-5 space-y-6">
            @csrf

            {{-- ── Custom Multi-Select Dropdown with Integrated Chips ── --}}
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-semibold text-gray-700">Pilih Armada</label>
                    <button type="button" id="btn-select-all-toggle"
                            class="text-xs font-medium text-blue-600 hover:text-blue-800 transition-colors">
                        Pilih Semua
                    </button>
                </div>

                {{-- Custom Dropdown Trigger + Chip Container --}}
                <div id="armada-dropdown-wrapper" class="relative">

                    {{-- The "input box" that shows chips + opens dropdown --}}
                    <div id="armada-chip-box"
                         class="min-h-[42px] w-full border border-gray-300 rounded-lg px-3 py-2 cursor-pointer
                                focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500
                                flex flex-wrap gap-1.5 items-center transition-colors hover:border-blue-400 bg-white"
                         tabindex="0" role="combobox" aria-expanded="false" aria-haspopup="listbox"
                         aria-label="Pilih Armada">

                        {{-- Chips injected here by JS --}}
                        <span id="chip-placeholder" class="text-sm text-gray-400 select-none">
                            Klik untuk pilih armada...
                        </span>

                        <svg class="w-4 h-4 text-gray-400 ml-auto shrink-0 transition-transform duration-200"
                             id="dropdown-chevron" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </div>

                    {{-- Daftar pilihan armada disembunyikan sampai pengguna membuka dropdown. --}}
                    <div id="armada-dropdown-list"
                         class="absolute left-0 right-0 top-full mt-1 z-30 hidden
                                bg-white border border-gray-200 rounded-xl shadow-lg
                                max-h-56 overflow-y-auto divide-y divide-gray-100"
                         role="listbox" aria-label="Daftar Armada">

                        @if(isset($armadas) && $armadas->count())
                            @foreach($armadas as $armada)
                            <label for="armada_{{ $armada->id }}"
                                   class="flex items-center gap-3 px-4 py-3 hover:bg-blue-50 cursor-pointer
                                          transition-colors group select-none"
                                   role="option">
                                <input type="checkbox"
                                       name="armada_ids[]"
                                       value="{{ $armada->id }}"
                                       id="armada_{{ $armada->id }}"
                                       data-label="{{ $armada->fleet_number ?? '-' }}"
                                       class="armada-checkbox w-4 h-4 border border-gray-300 rounded
                                              text-blue-600 focus:ring-blue-500"
                                       {{ (is_array(old('armada_ids')) && in_array($armada->id, old('armada_ids'))) ? 'checked' : '' }}>
                                <span class="text-sm text-gray-700 group-hover:text-gray-900 flex-1 min-w-0">
                                    {{ $armada->fleet_number ?? '-' }}
                                    <span class="text-gray-400 ml-1 text-xs">({{ $armada->nomor_polisi }})</span>
                                </span>
                            </label>
                            @endforeach
                        @else
                            <div class="px-4 py-6 text-center text-sm text-gray-400">
                                Tidak ada data armada.
                            </div>
                        @endif
                    </div>
                </div>

                <p class="text-xs text-gray-400 mt-1.5">* Minimal 2 armada harus dipilih.</p>
            </div>

            {{-- ── Periode Waktu ────────────────────────────────────── --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Periode Waktu</label>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Bulan / Tahun Mulai</label>
                        <input type="month" name="start_date"
                               value="{{ old('start_date', '2026-01') }}" required
                               class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"/>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Bulan / Tahun Selesai</label>
                        <input type="month" name="end_date"
                               value="{{ old('end_date', '2026-03') }}" required
                               class="w-full px-3 py-2.5 text-sm bg-white border border-gray-300 rounded-lg
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"/>
                    </div>
                </div>
            </div>

            {{-- Tombol utama untuk menjalankan analisis DEA. --}}
            <button type="submit"
                    class="w-full py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700
                           rounded-lg transition-colors shadow-sm flex items-center justify-center gap-2">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/>
                    <polyline points="16 7 22 7 22 13"/>
                </svg>
                Analisis
            </button>

        </form>
    </aside>

    {{-- ── MAIN CONTENT AREA ─────────────────────────────────────── --}}
    <div class="flex-1 min-w-0 space-y-5">

        {{-- Bar atas: tombol filter dan ekspor hasil analisis. --}}
        <div class="flex items-center justify-between gap-3 flex-wrap">
            <button id="btn-toggle-filter"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium border border-gray-300
                           bg-white hover:bg-gray-50 text-gray-700 rounded-lg transition-colors shadow-sm">
                <svg id="toggle-filter-icon" class="w-4 h-4 text-gray-500 transition-transform duration-300"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                </svg>
                <span id="toggle-filter-label">Sembunyikan Filter</span>
            </button>

            @if(isset($results))
            <x-action-button type="button" onclick="exportTableToCSV('dea-results-table', 'dea_results.csv')" variant="success" icon="csv">
                Ekspor CSV
            </x-action-button>
            @endif
        </div>

        {{-- Pesan validasi ditampilkan di atas hasil agar mudah ditemukan pengguna. --}}
        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-600 p-4 rounded-xl text-sm">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- ── RESULTS ─────────────────────────────────────────────── --}}
        @if(!isset($results))
            {{-- Empty / landing state --}}
            <div class="flex items-center justify-center py-28 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                        <svg class="w-8 h-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/>
                            <polyline points="16 7 22 7 22 13"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-900 mb-2">Mulai Analisis DEA</h2>
                    <p class="text-gray-500 max-w-md text-sm">
                        Pilih armada dan periode melalui panel filter di kiri,
                        lalu klik <strong>Analisis</strong> untuk melihat hasil efisiensi.
                    </p>
                </div>
            </div>
        @else
            {{-- ── Summary cards ────────────────────────────────────── --}}
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                    <div class="text-sm text-gray-500 mb-1">Total Armada</div>
                    <div class="text-2xl font-bold text-gray-900">{{ count($results) }}</div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                    <div class="text-sm text-gray-500 mb-1">Efisien</div>
                    <div class="text-2xl font-bold text-green-600">
                        {{ collect($results)->where('Efisiensi', '>=', 1)->count() }}
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                    <div class="text-sm text-gray-500 mb-1">Perlu Perbaikan</div>
                    <div class="text-2xl font-bold text-amber-600">
                        {{ collect($results)->where('Efisiensi', '<', 1)->count() }}
                    </div>
                </div>
            </div>

            {{-- ── Results Table ─────────────────────────────────────── --}}
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900">Hasil Analisis DEA</h2>
                </div>
                <div class="overflow-x-auto">
                    <table id="dea-results-table" class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Armada</th>
                                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Polisi</th>
                                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peers</th>
                                <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan (Rp)</th>
                                <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Km Tempuh</th>
                                <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Biaya Aktual (Rp)</th>
                                <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Biaya Ideal (Rp)</th>
                                <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Skor Efisiensi</th>
                                <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($results as $row)
                            <tr class="hover:bg-gray-50 transition-colors">

                                {{-- Armada (fleet number as primary identifier) --}}
                                <td class="px-5 py-4 whitespace-nowrap font-semibold text-gray-900">
                                    {{ $row['fleet_number'] ?? $row['DMU'] }}
                                </td>

                                {{-- Nomor Polisi (license plate) --}}
                                <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                                    {{ $row['nomor_polisi'] ?? '-' }}
                                </td>

                                {{-- Peers (efficient benchmark DMUs) --}}
                                <td class="px-5 py-4 text-gray-500 max-w-[160px]">
                                    @php $peers = $row['Peers'] ?? '-'; @endphp
                                    @if($peers && $peers !== '-')
                                        <span class="inline-block leading-snug">{{ $peers }}</span>
                                    @else
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>

                                {{-- Pendapatan --}}
                                <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">
                                    Rp {{ number_format($row['Pendapatan'] ?? 0, 0, ',', '.') }}
                                </td>

                                {{-- Km Tempuh --}}
                                <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">
                                    {{ number_format($row['Kilometer_Tempuh'] ?? 0, 1, ',', '.') }} km
                                </td>

                                {{-- Biaya Aktual --}}
                                <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">
                                    Rp {{ number_format($row['Total_Input'] ?? 0, 0, ',', '.') }}
                                </td>

                                {{-- Biaya Ideal --}}
                                <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">
                                    Rp {{ number_format($row['Biaya_Ideal'] ?? 0, 0, ',', '.') }}
                                </td>

                                {{-- Skor Efisiensi --}}
                                <td class="px-5 py-4 whitespace-nowrap text-center">
                                    @php $eff = $row['Efisiensi'] ?? 0; @endphp
                                    @if($eff >= 1)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-500 text-white">
                                            {{ number_format($eff, 4) }}
                                        </span>
                                    @elseif($eff >= 0.75)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-amber-500 text-white">
                                            {{ number_format($eff, 4) }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-red-500 text-white">
                                            {{ number_format($eff, 4) }}
                                        </span>
                                    @endif
                                </td>

                                {{-- Status Badge --}}
                                <td class="px-5 py-4 whitespace-nowrap text-center">
                                    @if(($row['Efisiensi'] ?? 0) >= 1)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                            Efisien
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Tidak Efisien
                                        </span>
                                    @endif
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>{{-- /main content --}}
</div>{{-- /dea-layout --}}


{{-- ════════════════════════════════════════════════════════════════
     JAVASCRIPT
════════════════════════════════════════════════════════════════════ --}}
<script>
(function () {
    'use strict';

    /* ════════════════════════════════════════════════
       1. COLLAPSIBLE SIDEBAR
    ═════════════════════════════════════════════════ */
    const sidebar     = document.getElementById('filter-sidebar');
    const btnToggle   = document.getElementById('btn-toggle-filter');
    const toggleLabel = document.getElementById('toggle-filter-label');
    const toggleIcon  = document.getElementById('toggle-filter-icon');
    let sidebarOpen   = true;

    btnToggle.addEventListener('click', function () {
        sidebarOpen = !sidebarOpen;
        if (sidebarOpen) {
            // Expand
            sidebar.style.width  = '';
            sidebar.style.opacity = '1';
            sidebar.style.overflow = '';
            sidebar.style.marginRight = '';
            toggleLabel.textContent = 'Sembunyikan Filter';
            toggleIcon.style.transform = '';
        } else {
            // Collapse
            sidebar.style.width  = '0';
            sidebar.style.opacity = '0';
            sidebar.style.overflow = 'hidden';
            sidebar.style.marginRight = '0';
            toggleLabel.textContent = 'Tampilkan Filter';
            toggleIcon.style.transform = 'rotate(180deg)';
        }
    });

    /* ════════════════════════════════════════════════
       2. CUSTOM MULTI-SELECT DROPDOWN WITH INTEGRATED CHIPS
    ═════════════════════════════════════════════════ */
    const chipBox         = document.getElementById('armada-chip-box');
    const dropdownList    = document.getElementById('armada-dropdown-list');
    const chevron         = document.getElementById('dropdown-chevron');
    const placeholder     = document.getElementById('chip-placeholder');
    const btnSelectAll    = document.getElementById('btn-select-all-toggle');
    const checkboxes      = document.querySelectorAll('.armada-checkbox');

    let dropdownOpen = false;

    /* ── Open / Close dropdown ── */
    function openDropdown() {
        dropdownList.classList.remove('hidden');
        chevron.style.transform = 'rotate(180deg)';
        chipBox.setAttribute('aria-expanded', 'true');
        dropdownOpen = true;
    }
    function closeDropdown() {
        dropdownList.classList.add('hidden');
        chevron.style.transform = '';
        chipBox.setAttribute('aria-expanded', 'false');
        dropdownOpen = false;
    }
    function toggleDropdown() { dropdownOpen ? closeDropdown() : openDropdown(); }

    chipBox.addEventListener('click', function (e) {
        // If the click was on a chip-remove button, don't toggle dropdown
        if (e.target.closest('.chip-remove-btn')) return;
        toggleDropdown();
    });
    chipBox.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggleDropdown(); }
        if (e.key === 'Escape') closeDropdown();
    });

    /* Close when clicking outside */
    document.addEventListener('click', function (e) {
        if (!chipBox.contains(e.target) && !dropdownList.contains(e.target)) {
            closeDropdown();
        }
    });

    /* Stop clicks inside the list from bubbling to the document listener */
    dropdownList.addEventListener('click', function (e) { e.stopPropagation(); });

    /* ── Render chips inside the chipBox ── */
    function renderChips() {
        /* Remove all existing chips (not the placeholder or chevron) */
        chipBox.querySelectorAll('.armada-chip').forEach(function (c) { c.remove(); });

        const checked = Array.from(checkboxes).filter(cb => cb.checked);

        if (checked.length === 0) {
            placeholder.style.display = '';
        } else {
            placeholder.style.display = 'none';
            checked.forEach(function (cb) {
                const label = cb.dataset.label || cb.value;
                const chip  = document.createElement('span');
                chip.className = 'armada-chip inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full ' +
                                 'text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200 ' +
                                 'shrink-0 max-w-[120px]';
                chip.innerHTML =
                    '<span class="truncate">' + escHtml(label) + '</span>' +
                    '<button type="button" class="chip-remove-btn text-blue-500 hover:text-blue-900 ' +
                    'leading-none font-bold flex-shrink-0" data-cb-id="' + cb.id + '" ' +
                    'aria-label="Hapus ' + escHtml(label) + '">×</button>';

                /* Insert before the chevron */
                chipBox.insertBefore(chip, chevron);
            });
        }

        /* Attach remove handlers */
        chipBox.querySelectorAll('.chip-remove-btn').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const cb = document.getElementById(btn.dataset.cbId);
                if (cb) { cb.checked = false; syncSelectAll(); renderChips(); }
            });
        });

        syncSelectAll();
    }

    /* ── Escape HTML ── */
    function escHtml(str) {
        return String(str).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    /* ── Sync "Select All" button label ── */
    function syncSelectAll() {
        const total   = checkboxes.length;
        const checked = Array.from(checkboxes).filter(cb => cb.checked).length;
        if (checked === total && total > 0) {
            btnSelectAll.textContent = 'Batal Semua';
        } else {
            btnSelectAll.textContent = 'Pilih Semua';
        }
    }

    /* ── Checkbox change → re-render chips ── */
    checkboxes.forEach(function (cb) {
        cb.addEventListener('change', function () { renderChips(); });
    });

    /* ── Select All toggle ── */
    btnSelectAll.addEventListener('click', function () {
        const allChecked = Array.from(checkboxes).every(cb => cb.checked);
        checkboxes.forEach(function (cb) { cb.checked = !allChecked; });
        renderChips();
    });

    /* ── Init on page load (restore old() values after validation error) ── */
    renderChips();

    /* Reopen sidebar on validation error so user can see the form */
    @if($errors->any())
        if (!sidebarOpen) { btnToggle.click(); }
    @endif


    /* ════════════════════════════════════════════════
       3. CSV EXPORT
    ═════════════════════════════════════════════════ */
    window.exportTableToCSV = function (tableId, filename) {
        const table = document.getElementById(tableId);
        if (!table) return;

        const rows    = table.querySelectorAll('thead tr, tbody tr');
        const csvData = [];

        rows.forEach(function (row) {
            const firstCell = row.querySelector('td[colspan], th[colspan]');
            if (firstCell) return; // skip empty-state rows

            const cols    = row.querySelectorAll('th, td');
            const rowData = [];
            cols.forEach(function (col) {
                let text = col.innerText.replace(/\s+/g, ' ').trim();

                // Only strip formatting on currency / distance cells.
                // IMPORTANT: Do NOT strip dots globally — that would corrupt
                // plain decimal scores like "0.9856" → "09856".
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
    };

})();
</script>

@endsection
