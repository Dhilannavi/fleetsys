@extends('layouts.app')
@section('header_title', 'Kelola Maintenance')
@section('header_subtitle', 'Pilih kendaraan untuk melihat atau mengelola riwayat maintenance')
@section('content')

{{-- ── Toolbar ──────────────────────────────────────────────────────── --}}
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <h2 class="text-lg font-semibold text-gray-900">Daftar Kendaraan</h2>
    <a href="{{ route('maintenances.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors inline-flex items-center gap-2">
        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Tambah Maintenance
    </a>
</div>

@if(session('success'))
<div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm flex items-center gap-2">
    <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
    </svg>
    {{ session('success') }}
</div>
@endif

{{-- ── Master Table: Daftar Kendaraan ──────────────────────────────── --}}
<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="font-semibold text-gray-900">Daftar Kendaraan</h2>
        <p class="text-sm text-gray-500 mt-0.5">Klik "Detail" untuk melihat riwayat maintenance kendaraan.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full" id="armada-maintenance-table">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Fleet Number</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nomor Polisi</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tipe Kendaraan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Merk Kendaraan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status Armada</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Total Maintenance</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($armadas as $armada)
                @php
                    $statusColor = match($armada->status_armada) {
                        'aktif'       => 'bg-green-100 text-green-700',
                        'maintenance' => 'bg-orange-100 text-orange-700',
                        'tidak aktif' => 'bg-gray-100 text-gray-700',
                        default       => 'bg-gray-100 text-gray-700',
                    };
                @endphp
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $armada->fleet_number }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-mono">{{ $armada->nomor_polisi }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $armada->tipe_kendaraan }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $armada->merk_kendaraan }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                            {{ ucfirst($armada->status_armada) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            {{ $armada->maintenances_count }} catatan
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        {{-- Tombol detail memakai komponen aksi bersama. --}}
                        <x-action-button href="{{ route('maintenances.armada', $armada->id) }}" variant="primary" icon="detail">Detail</x-action-button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-400">
                        <svg class="mx-auto w-10 h-10 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l1 1h10l1-1z"/>
                        </svg>
                        Belum ada data armada.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
