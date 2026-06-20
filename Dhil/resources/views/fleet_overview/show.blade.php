@extends('layouts.app')
@section('header_title', $armada->fleet_number . ' - Detail Armada')
@section('header_subtitle', 'Performa operasional armada')
@section('content')

{{-- ── Back Button ──────────────────────────────────────────────── --}}
<div class="mb-6">
    <a href="{{ route('fleet-overview.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">
        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
        Kembali ke Ringkasan Armada
    </a>
</div>

{{-- ── Armada Header ────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-blue-100 flex items-center justify-center">
                <svg class="w-7 h-7 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $armada->fleet_number }}</h2>
                <p class="text-sm text-gray-500">{{ $armada->nomor_polisi }} • {{ $armada->tipe_kendaraan ?? '-' }} • {{ $armada->merk_kendaraan ?? '-' }}</p>
            </div>
        </div>
        @if($armada->status_armada === 'aktif')
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
        @elseif($armada->status_armada === 'maintenance')
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Maintenance</span>
        @else
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Tidak Aktif</span>
        @endif
    </div>
</div>

{{-- ── Filter Bar ───────────────────────────────────────────────── --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 mb-6">
    <form method="GET" action="{{ route('fleet-overview.show', $armada) }}" class="flex flex-wrap items-end gap-4">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ $chartDateFromValue }}"
                   class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ $chartDateToValue }}"
                   class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Klien</label>
            <select name="client_id" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">Semua Klien</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>{{ $client->client_name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Status DO</label>
            <select name="do_status" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">Semua Status</option>
                <option value="Selesai" {{ request('do_status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="Dalam Perjalanan" {{ request('do_status') === 'Dalam Perjalanan' ? 'selected' : '' }}>Dalam Perjalanan</option>
                <option value="Pending" {{ request('do_status') === 'Pending' ? 'selected' : '' }}>Pending</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Tipe Maintenance</label>
            <select name="maintenance_type_id" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="">Semua Tipe</option>
                @foreach($maintenanceTypes as $type)
                    <option value="{{ $type->id }}" {{ request('maintenance_type_id') == $type->id ? 'selected' : '' }}>{{ $type->maintype_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-colors">
                Filter
            </button>
            <a href="{{ route('fleet-overview.show', $armada) }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 rounded-lg transition-colors">
                Reset
            </a>
        </div>
    </form>
</div>

{{-- ── KPI Cards ────────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Pendapatan</p>
        <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Biaya</p>
        <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
        <p class="text-xs text-gray-400 mt-0.5">Uang Jalan + Maintenance</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Margin Operasional</p>
        <p class="text-xl font-bold {{ $operationalMargin >= 0 ? 'text-green-600' : 'text-red-600' }} mt-1">
            Rp {{ number_format($operationalMargin, 0, ',', '.') }}
        </p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Jarak</p>
        <p class="text-xl font-bold text-gray-900 mt-1">{{ number_format($totalDistance, 1, ',', '.') }} km</p>
    </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Uang Jalan</p>
        <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalUangJalan, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Biaya Maintenance</p>
        <p class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalMaintenanceCost, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Delivery Order</p>
        <p class="text-xl font-bold text-gray-900 mt-1">{{ number_format($totalDeliveryOrders) }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Catatan Maintenance</p>
        <p class="text-xl font-bold text-gray-900 mt-1">{{ number_format($totalMaintenanceRecords) }}</p>
    </div>
</div>

{{-- Grafik pendapatan dibanding biaya. --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-6">
    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Pendapatan vs Biaya</h3>
            <p class="text-sm text-gray-500 mt-1">{{ $chartDateFromValue }} sampai {{ $chartDateToValue }}</p>
        </div>
        <span class="text-xs font-medium text-gray-500 bg-gray-50 border border-gray-200 rounded-full px-3 py-1">
            {{ $chartGroupByDay ? 'Harian' : 'Bulanan' }}
        </span>
    </div>
    <div style="height: 260px;">
        <canvas id="fleetRevenueExpenseChart"></canvas>
    </div>
</div>

{{-- ── Tabs ─────────────────────────────────────────────────────── --}}
<div class="mb-6">
    <div class="border-b border-gray-200">
        <nav class="flex gap-6" id="fleet-tabs">
            <button type="button" data-tab="delivery-orders"
                    class="tab-btn pb-3 px-1 text-sm font-medium border-b-2 border-blue-600 text-blue-600 transition-colors">
                Riwayat Delivery Order ({{ $totalDeliveryOrders }})
            </button>
            <button type="button" data-tab="maintenance"
                    class="tab-btn pb-3 px-1 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition-colors">
                Riwayat Maintenance ({{ $totalMaintenanceRecords }})
            </button>
        </nav>
    </div>
</div>

{{-- Tab riwayat delivery order armada. --}}
<div id="tab-delivery-orders" class="tab-content">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Klien</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Area Muat</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tujuan</th>
                        <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Jarak (km)</th>
                        <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Uang Jalan</th>
                        <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Pendapatan</th>
                        <th class="px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($deliveryOrders as $do)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">{{ \Carbon\Carbon::parse($do->delivery_date)->format('d M Y') }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">{{ $do->client->client_name ?? '-' }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">{{ $do->loading_area }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">{{ $do->tujuan }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">{{ number_format($do->jarak, 1, ',', '.') }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">Rp {{ number_format($do->uang_jalan, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right font-medium">Rp {{ number_format($do->income, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-center">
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
                        <td colspan="8" class="px-5 py-12 text-center text-gray-400">
                            <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"></path></svg>
                            Tidak ada delivery order untuk armada ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($deliveryOrders->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $deliveryOrders->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Tab riwayat maintenance armada. --}}
<div id="tab-maintenance" class="tab-content hidden">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe Maintenance</th>
                        <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Odometer</th>
                        <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Biaya Maintenance</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($maintenances as $maint)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">{{ \Carbon\Carbon::parse($maint->maintenance_date)->format('d M Y') }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">{{ $maint->maintenanceType->maintype_name ?? '-' }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right">{{ number_format($maint->odometer, 0, ',', '.') }} km</td>
                        <td class="px-5 py-4 whitespace-nowrap text-gray-900 text-right font-medium">Rp {{ number_format($maint->biaya_maintenance, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-gray-600 max-w-xs truncate">{{ $maint->description ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-gray-400">
                            <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
                            Tidak ada data maintenance untuk armada ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($maintenances->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $maintenances->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Script lokal untuk tab dan grafik pendapatan dibanding biaya. --}}
<script>
(function() {
    // Mengatur pergantian tab riwayat.
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const target = this.dataset.tab;

            tabBtns.forEach(b => {
                b.classList.remove('border-blue-600', 'text-blue-600');
                b.classList.add('border-transparent', 'text-gray-500');
            });
            this.classList.remove('border-transparent', 'text-gray-500');
            this.classList.add('border-blue-600', 'text-blue-600');

            tabContents.forEach(c => c.classList.add('hidden'));
            document.getElementById('tab-' + target).classList.remove('hidden');
        });
    });

    // Menggambar grafik pendapatan dan biaya.
    const monthlyData = @json($monthlyData);
    window.renderFleetLineChart('fleetRevenueExpenseChart', {
        labels: monthlyData.map(item => item.label),
        datasets: [
            {
                label: 'Pendapatan',
                data: monthlyData.map(item => item.revenue),
                color: '#2563eb',
                fillColor: 'rgba(37, 99, 235, 0.10)',
            },
            {
                label: 'Biaya',
                data: monthlyData.map(item => item.expense),
                color: '#ef4444',
                fillColor: 'rgba(239, 68, 68, 0.08)',
            },
        ],
    });
})();
</script>

@endsection
