@extends('layouts.app')
@section('header_title', 'Detail Riwayat DEA')
@section('header_subtitle', 'Hasil analisis DEA tersimpan - hanya baca')
@section('content')

{{-- Navigasi kembali dan aksi ekspor hasil riwayat DEA. --}}
<div class="flex items-center justify-between mb-6">
    <a href="{{ route('dea.history') }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">
        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Kembali ke Riwayat
    </a>
    {{-- Tombol ekspor memakai komponen aksi agar gaya dan label tetap konsisten. --}}
    <x-action-button href="{{ route('dea.history.export', $analysis) }}" variant="success" icon="csv">Ekspor CSV</x-action-button>
</div>

{{-- ── Header Info ──────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Analisis</p>
            <p class="text-sm font-semibold text-gray-900 mt-1">{{ $analysis->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</p>
            <p class="text-sm font-semibold text-gray-900 mt-1">{{ $analysis->start_date }} — {{ $analysis->end_date }}</p>
        </div>
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total DMU</p>
            <p class="text-sm font-semibold text-gray-900 mt-1">{{ $analysis->count_dmus ?? $results->count() }}</p>
        </div>
        <div>
            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat Oleh</p>
            <p class="text-sm font-semibold text-gray-900 mt-1">{{ $analysis->user->full_name ?? '-' }}</p>
        </div>
    </div>
</div>

{{-- ── Summary Cards ────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Rata-rata Efisiensi</p>
        <p class="text-2xl font-bold {{ $avgEfficiency >= 1 ? 'text-green-600' : ($avgEfficiency >= 0.75 ? 'text-amber-600' : 'text-red-600') }} mt-1">
            {{ number_format($avgEfficiency, 4) }}
        </p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Armada Efisien</p>
        <p class="text-2xl font-bold text-green-600 mt-1">{{ $efficientCount }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Armada Tidak Efisien</p>
        <p class="text-2xl font-bold text-red-600 mt-1">{{ $inefficientCount }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Potensi Penghematan</p>
        <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalSavings, 0, ',', '.') }}</p>
    </div>
</div>

{{-- ── Results Table ────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-900">Detail Hasil DEA</h2>
        <p class="text-xs text-gray-400 mt-0.5">Data berasal dari hasil tersimpan. Tidak ada perhitungan ulang.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fleet Number</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Polisi</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Biaya Operasional (Rp)</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan (Rp)</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jarak (km)</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Skor Efisiensi</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peers</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Biaya Ideal (Rp)</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Potensi Penghematan (Rp)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($results->sortByDesc('efisiensi') as $result)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4 whitespace-nowrap font-semibold text-gray-900">
                        {{ $result->armada->fleet_number ?? 'Armada #' . $result->armada_id }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                        {{ $result->armada->nomor_polisi ?? '-' }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">
                        Rp {{ number_format($result->input_total_cost, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">
                        Rp {{ number_format($result->output2_income, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">
                        {{ number_format($result->output1_distance, 1, ',', '.') }} km
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-center">
                        @if($result->efisiensi >= 1)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-500 text-white">
                                {{ number_format($result->efisiensi, 4) }}
                            </span>
                        @elseif($result->efisiensi >= 0.75)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-amber-500 text-white">
                                {{ number_format($result->efisiensi, 4) }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-red-500 text-white">
                                {{ number_format($result->efisiensi, 4) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-center">
                        @if($result->efisiensi >= 1)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Efisien</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Tidak Efisien</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-gray-500 max-w-[160px]">
                        @if($result->peers && $result->peers !== '-' && $result->peers !== '')
                            <span class="inline-block leading-snug">{{ $result->peers }}</span>
                        @else
                            <span class="text-gray-300">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">
                        Rp {{ number_format($result->biaya_ideal, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-right {{ $result->potensi_penghematan > 0 ? 'text-red-600 font-medium' : 'text-gray-900' }}">
                        Rp {{ number_format($result->potensi_penghematan, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="px-5 py-12 text-center text-gray-400">
                        Tidak ada data hasil DEA pada sesi ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
