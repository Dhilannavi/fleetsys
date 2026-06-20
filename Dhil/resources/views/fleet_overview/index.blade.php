@extends('layouts.app')
@section('header_title', 'Ringkasan Armada')
@section('header_subtitle', 'Pantau pendapatan, biaya, jarak, dan margin operasional setiap armada')
@section('content')

{{-- ── Filter Bar ───────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 mb-6">
    <form method="GET" action="{{ route('fleet-overview.index') }}" class="flex flex-wrap items-end gap-4">
        <div class="flex-1 min-w-[180px]">
            <label class="block text-xs font-medium text-gray-500 mb-1">Cari Armada</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Fleet number / Nomor polisi"
                   class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ $dateFromValue }}"
                   class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ $dateToValue }}"
                   class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
            <select name="status_armada" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status_armada') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="tidak aktif" {{ request('status_armada') === 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                <option value="maintenance" {{ request('status_armada') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                Filter
            </button>
            <a href="{{ route('fleet-overview.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 rounded-lg transition-colors">
                Reset
            </a>
        </div>
    </form>
</div>

{{-- ── Summary Cards ────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pendapatan</p>
        <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($summaryRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Biaya</p>
        <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($summaryExpense, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-0.5">Uang Jalan + Maintenance</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Margin Operasional</p>
        <p class="text-xl font-bold {{ $summaryMargin >= 0 ? 'text-green-600' : 'text-red-600' }} mt-1">
            Rp {{ number_format($summaryMargin, 0, ',', '.') }}
        </p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Jarak</p>
        <p class="text-xl font-bold text-gray-900 mt-1">{{ number_format($summaryDistance, 1, ',', '.') }} km</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total DO</p>
        <p class="text-xl font-bold text-gray-900 mt-1">{{ number_format($summaryDeliveryOrders) }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Biaya Maintenance</p>
        <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($summaryMaintenanceCost, 0, ',', '.') }}</p>
    </div>
</div>

{{-- ── Highlight Cards ──────────────────────────────────────────── --}}
@if(count($fleetData) > 0)
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    @if($topRevenue)
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl border border-blue-200 p-5">
        <p class="text-xs font-medium text-blue-600 uppercase tracking-wider">Armada Pendapatan Tertinggi</p>
        <p class="text-lg font-bold text-blue-900 mt-1">{{ $topRevenue['armada']->fleet_number }}</p>
        <p class="text-sm text-blue-700 mt-0.5">Rp {{ number_format($topRevenue['total_revenue'], 0, ',', '.') }}</p>
    </div>
    @endif

    @if($highExpense)
    <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl border border-red-200 p-5">
        <p class="text-xs font-medium text-red-600 uppercase tracking-wider">Armada Biaya Tertinggi</p>
        <p class="text-lg font-bold text-red-900 mt-1">{{ $highExpense['armada']->fleet_number }}</p>
        <p class="text-sm text-red-700 mt-0.5">Rp {{ number_format($highExpense['total_expense'], 0, ',', '.') }}</p>
    </div>
    @endif

    @if($bestMargin)
    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl border border-green-200 p-5">
        <p class="text-xs font-medium text-green-600 uppercase tracking-wider">Margin Operasional Terbaik</p>
        <p class="text-lg font-bold text-green-900 mt-1">{{ $bestMargin['armada']->fleet_number }}</p>
        <p class="text-sm text-green-700 mt-0.5">Rp {{ number_format($bestMargin['operational_margin'], 0, ',', '.') }}</p>
    </div>
    @endif
</div>
@endif

{{-- Fleet Charts --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6">
    <div class="xl:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Pendapatan vs Biaya</h3>
                <p class="text-sm text-gray-500 mt-1">{{ $dateFromValue }} sampai {{ $dateToValue }}</p>
            </div>
            <span class="text-xs font-medium text-gray-500 bg-gray-50 border border-gray-200 rounded-full px-3 py-1">
                {{ $groupByDay ? 'Harian' : 'Bulanan' }}
            </span>
        </div>
        <div style="height: 280px;">
            <canvas id="fleetRevenueExpenseTrendChart"></canvas>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900">Status Armada</h3>
        <p class="text-sm text-gray-500 mt-1">{{ count($fleetData) }} armada sesuai filter</p>
        <div class="mt-4" style="height: 190px;">
            <canvas id="fleetStatusDonutChart"></canvas>
        </div>
        <div id="fleetStatusDonutLegend" class="mt-4 space-y-3"></div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6">
    <div class="xl:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900">Tren Jarak</h3>
        <p class="text-sm text-gray-500 mt-1">Total jarak delivery order pada periode filter</p>
        <div class="mt-4" style="height: 260px;">
            <canvas id="fleetDistanceTrendChart"></canvas>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900">Komposisi Biaya</h3>
        <p class="text-sm text-gray-500 mt-1">Uang Jalan + Maintenance</p>
        <div class="mt-4" style="height: 190px;">
            <canvas id="fleetExpenseDonutChart"></canvas>
        </div>
        <div id="fleetExpenseDonutLegend" class="mt-4 space-y-3"></div>
    </div>
</div>

{{-- ── Export Button ─────────────────────────────────────────────── --}}
<div class="flex justify-end mb-4">
    {{-- Tombol ekspor memakai komponen aksi agar gaya dan label tetap konsisten. --}}
    <x-action-button href="{{ route('fleet-overview.export', request()->query()) }}" variant="success" icon="csv">Ekspor CSV</x-action-button>
</div>

{{-- ── Performance Table ────────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-900">Performa Armada</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Fleet</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nomor Polisi</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Uang Jalan</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Biaya Maint.</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Biaya</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Margin Operasional</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jarak</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">DO</th>
                    <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($fleetData as $fleet)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4 whitespace-nowrap font-semibold text-gray-900">{{ $fleet['armada']->fleet_number }}</td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-600">{{ $fleet['armada']->nomor_polisi }}</td>
                    <td class="px-5 py-4 whitespace-nowrap text-center">
                        @if($fleet['armada']->status_armada === 'aktif')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                        @elseif($fleet['armada']->status_armada === 'maintenance')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Maintenance</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">Rp {{ number_format($fleet['total_revenue'], 0, ',', '.') }}</td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">Rp {{ number_format($fleet['total_uang_jalan'], 0, ',', '.') }}</td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">Rp {{ number_format($fleet['total_maintenance_cost'], 0, ',', '.') }}</td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right font-medium">Rp {{ number_format($fleet['total_expense'], 0, ',', '.') }}</td>
                    <td class="px-5 py-4 whitespace-nowrap text-right font-semibold {{ $fleet['operational_margin'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        Rp {{ number_format($fleet['operational_margin'], 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">{{ number_format($fleet['total_distance'], 1, ',', '.') }} km</td>
                    <td class="px-5 py-4 whitespace-nowrap text-center text-gray-700">{{ $fleet['total_delivery_orders'] }}</td>
                    <td class="px-5 py-4 whitespace-nowrap text-center">
                        {{-- Tombol detail memakai komponen aksi bersama. --}}
                        <x-action-button href="{{ route('fleet-overview.show', $fleet['armada']) }}" variant="primary" icon="detail">Detail</x-action-button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="px-5 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-14 h-14 rounded-full bg-gray-100 flex items-center justify-center mb-3">
                                <svg class="w-7 h-7 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                            </div>
                            <p class="text-sm text-gray-500">Tidak ada data armada yang sesuai filter.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const trendData = @json($trendData);
    const statusChartData = @json($statusChartData);
    const expenseCompositionData = @json($expenseCompositionData);

    window.renderFleetLineChart('fleetRevenueExpenseTrendChart', {
        labels: trendData.map(item => item.label),
        datasets: [
            {
                label: 'Pendapatan',
                data: trendData.map(item => item.revenue),
                color: '#2563eb',
                fillColor: 'rgba(37, 99, 235, 0.10)',
            },
            {
                label: 'Biaya',
                data: trendData.map(item => item.expense),
                color: '#ef4444',
                fillColor: 'rgba(239, 68, 68, 0.08)',
            },
        ],
    });

    window.renderFleetDonutChart('fleetStatusDonutChart', {
        items: statusChartData,
        legendId: 'fleetStatusDonutLegend',
        centerText: '{{ count($fleetData) }}',
        currency: false,
    });

    window.renderFleetBarChart('fleetDistanceTrendChart', {
        labels: trendData.map(item => item.label),
        currency: false,
        suffix: ' km',
        datasets: [
            {
                label: 'Jarak',
                data: trendData.map(item => item.distance),
                color: '#818cf8',
            },
        ],
    });

    window.renderFleetDonutChart('fleetExpenseDonutChart', {
        items: expenseCompositionData,
        legendId: 'fleetExpenseDonutLegend',
        centerText: 'Biaya',
        currency: true,
    });
});
</script>

@endsection
