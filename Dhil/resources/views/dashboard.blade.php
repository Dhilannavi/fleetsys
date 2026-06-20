@extends('layouts.app')
@section('header_title', 'Dashboard')
@section('header_subtitle', 'Ringkasan operasional manajemen armada')
@section('content')

{{-- ── Welcome & Period ─────────────────────────────────────────── --}}
<div class="mb-6">
    <h2 class="text-xl font-semibold text-gray-900">
        Selamat datang, {{ Auth::user()->full_name ?? 'Pengguna' }}!
    </h2>
    <p class="text-sm text-gray-500 mt-1">
        Periode: <span class="font-medium text-gray-700">{{ $startMonth->translatedFormat('F Y') }}</span>
    </p>
</div>

{{-- ── KPI Cards ────────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-6">
    {{-- Total Armada --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Armada</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalArmada }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
            </div>
        </div>
    </div>

    {{-- Active Armada --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Armada Aktif</p>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ $activeArmada }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
        </div>
    </div>

    {{-- Maintenance Armada --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Armada Maintenance</p>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $maintenanceArmada }}</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
            </div>
        </div>
    </div>

    {{-- Delivery order bulan ini. --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Delivery Order</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $deliveryOrdersThisMonth }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Bulan ini</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"></path></svg>
            </div>
        </div>
    </div>

    {{-- Total jarak tempuh. --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Jarak</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalDistance, 1, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-0.5">km bulan ini</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-sky-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-sky-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"></polygon></svg>
            </div>
        </div>
    </div>
</div>

{{-- ── Financial KPI Cards ──────────────────────────────────────── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    {{-- Pendapatan. --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pendapatan</p>
                <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Bulan ini</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </div>
        </div>
    </div>

    {{-- Uang Jalan --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Uang Jalan</p>
                <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalUangJalan, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Bulan ini</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline><polyline points="17 18 23 18 23 12"></polyline></svg>
            </div>
        </div>
    </div>

    {{-- Maintenance Cost --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Biaya Maintenance</p>
                <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalMaintenanceCost, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-0.5">Bulan ini</p>
            </div>
            <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
            </div>
        </div>
    </div>

    {{-- Operational Margin --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Margin Operasional</p>
                <p class="text-xl font-bold {{ $operationalMargin >= 0 ? 'text-green-600' : 'text-red-600' }} mt-1">
                    Rp {{ number_format($operationalMargin, 0, ',', '.') }}
                </p>
                <p class="text-xs text-gray-400 mt-0.5">Pendapatan - Biaya</p>
            </div>
            <div class="w-10 h-10 rounded-lg {{ $operationalMargin >= 0 ? 'bg-green-100' : 'bg-red-100' }} flex items-center justify-center">
                @if($operationalMargin >= 0)
                <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
                @else
                <svg class="w-5 h-5 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"></polyline><polyline points="17 18 23 18 23 12"></polyline></svg>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- ── Shortcut Buttons ─────────────────────────────────────────── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <a href="{{ route('delivery_orders.create') }}" class="flex items-center gap-3 p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-blue-200 transition-all group">
        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center group-hover:bg-blue-200 transition-colors">
            <svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-900">Tambah Delivery Order</p>
            <p class="text-xs text-gray-400">Buat DO baru</p>
        </div>
    </a>

    <a href="{{ route('maintenances.create') }}" class="flex items-center gap-3 p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-amber-200 transition-all group">
        <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center group-hover:bg-amber-200 transition-colors">
            <svg class="w-5 h-5 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-900">Tambah Maintenance</p>
            <p class="text-xs text-gray-400">Catat maintenance</p>
        </div>
    </a>

    <a href="{{ route('dea.index') }}" class="flex items-center gap-3 p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-indigo-200 transition-all group">
        <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center group-hover:bg-indigo-200 transition-colors">
            <svg class="w-5 h-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline><polyline points="16 7 22 7 22 13"></polyline></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-900">Jalankan Analisis DEA</p>
            <p class="text-xs text-gray-400">Analisis efisiensi</p>
        </div>
    </a>

    <a href="{{ route('fleet-overview.index') }}" class="flex items-center gap-3 p-4 bg-white rounded-xl border border-gray-100 shadow-sm hover:shadow-md hover:border-green-200 transition-all group">
        <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center group-hover:bg-green-200 transition-colors">
            <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-900">Ringkasan Armada</p>
            <p class="text-xs text-gray-400">Performa armada</p>
        </div>
    </a>
</div>

{{-- Grafik pendapatan dibanding biaya. --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Pendapatan vs Biaya (6 Bulan Terakhir)</h3>
    <div style="height: 280px;">
        <canvas id="revenueExpenseChart"></canvas>
    </div>
</div>

{{-- ── Recent Tables ────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

    {{-- Delivery order terbaru. --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-900">Delivery Order Terbaru</h3>
            <a href="{{ route('delivery_orders.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-800">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Klien</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Armada</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Pendapatan</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentDeliveryOrders as $do)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ \Carbon\Carbon::parse($do->delivery_date)->format('d M Y') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $do->client->client_name ?? '-' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $do->armada->fleet_number ?? '-' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-900 text-right font-medium">Rp {{ number_format($do->income, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-center">
                            @if(strtolower($do->status) === 'selesai')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">{{ $do->status }}</span>
                            @elseif(strtolower($do->status) === 'dalam perjalanan')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">{{ $do->status }}</span>
                            @elseif(strtolower($do->status) === 'pending')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-700">{{ $do->status }}</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">{{ $do->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                            <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"></path></svg>
                            Belum ada delivery order.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Maintenance --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-900">Maintenance Terbaru</h3>
            <a href="{{ route('maintenances.index') }}" class="text-xs font-medium text-blue-600 hover:text-blue-800">Lihat Semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Armada</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Biaya</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentMaintenances as $maint)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ \Carbon\Carbon::parse($maint->maintenance_date)->format('d M Y') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $maint->armada->fleet_number ?? '-' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $maint->maintenanceType->maintype_name ?? '-' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-900 text-right font-medium">Rp {{ number_format($maint->biaya_maintenance, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-400">
                            <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                            Belum ada data maintenance.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Script grafik lokal untuk ringkasan pendapatan dan biaya. --}}
<script>
(function() {
    const monthlyData = @json($monthlyData);
    window.renderFleetBarChart('revenueExpenseChart', {
        labels: monthlyData.map(item => item.label),
        datasets: [
            {
                label: 'Pendapatan',
                data: monthlyData.map(item => item.revenue),
                color: '#2563eb',
            },
            {
                label: 'Biaya',
                data: monthlyData.map(item => item.expense),
                color: '#ef4444',
            },
        ],
    });
})();
</script>

@endsection
