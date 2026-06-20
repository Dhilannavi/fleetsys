@extends('layouts.app')
@section('header_title', 'Riwayat DEA')
@section('header_subtitle', 'Riwayat sesi analisis DEA yang tersimpan')
@section('content')

{{-- ── Filter Bar ───────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 mb-6">
    <form method="GET" action="{{ route('dea.history') }}" class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[200px]">
            <label class="block text-xs font-medium text-gray-500 mb-1">Cari Periode</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="cth: 2026-01"
                   class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                Filter
            </button>
            <a href="{{ route('dea.history') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 rounded-lg transition-colors">
                Reset
            </a>
        </div>
    </form>
</div>

{{-- Tabel riwayat sesi analisis DEA. --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-900">Riwayat Analisis DEA</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Analisis</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Total DMU</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Rata-rata Efisiensi</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Efisien</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tidak Efisien</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat Oleh</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($analyses as $analysis)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                        {{ $analysis->created_at->format('d M Y H:i') }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-900 font-medium">
                        {{ $analysis->start_date }} — {{ $analysis->end_date }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-center text-gray-700">
                        {{ $analysis->count_dmus ?? $analysis->results_count }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-center">
                        @php $avg = $analysis->avg_efficiency; @endphp
                        @if($avg >= 1)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                {{ number_format($avg, 4) }}
                            </span>
                        @elseif($avg >= 0.75)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                {{ number_format($avg, 4) }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                {{ number_format($avg, 4) }}
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                            {{ $analysis->efficient_count }}
                        </span>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-center">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                            {{ $analysis->inefficient_count }}
                        </span>
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                        {{ $analysis->user->full_name ?? '-' }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-center">
                        <div class="flex items-center justify-center gap-2">
                            {{-- Tombol aksi memakai komponen bersama agar tampilan dan bahasa tetap konsisten. --}}
                            <x-action-button href="{{ route('dea.history.show', $analysis) }}" variant="primary" icon="detail">Detail</x-action-button>
                            <x-action-button href="{{ route('dea.history.export', $analysis) }}" variant="success" icon="csv">CSV</x-action-button>
                            @if(Auth::check() && strtolower(Auth::user()->role->role_name ?? '') === 'admin')
                            <form action="{{ route('dea.history.destroy', $analysis) }}" method="POST" class="delete-form inline">
                                @csrf
                                @method('DELETE')
                                <x-action-button type="submit" variant="danger" icon="delete">Hapus</x-action-button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-5 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                <svg class="w-7 h-7 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                            </div>
                            <p class="text-sm text-gray-500">Belum ada riwayat analisis DEA.</p>
                            <a href="{{ route('dea.index') }}" class="mt-2 text-sm font-medium text-blue-600 hover:text-blue-800">Jalankan Analisis DEA →</a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($analyses->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $analyses->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
