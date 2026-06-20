<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\DeliveryOrder;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * DashboardController
 *
 * Displays the main operational dashboard with KPI cards,
 * recent activity tables, and shortcut buttons.
 */
class DashboardController extends Controller
{
    /**
     * Display the main dashboard.
     *
     * Shows KPI summary for the current month (or requested period),
     * recent delivery orders, and recent maintenance records.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Determine period boundaries
        if ($request->filled('month')) {
            $startMonth = Carbon::createFromFormat('Y-m', $request->month)->startOfMonth();
            $endMonth   = Carbon::createFromFormat('Y-m', $request->month)->endOfMonth();
        } else {
            $startMonth = Carbon::now()->startOfMonth();
            $endMonth   = Carbon::now()->endOfMonth();
        }

        // ── Armada KPIs ──
        $totalArmada       = Armada::count();
        $activeArmada      = Armada::where('status_armada', 'aktif')->count();
        $maintenanceArmada = Armada::where('status_armada', 'maintenance')->count();

        // ── Delivery Order KPIs (current month) ──
        $doQuery = DeliveryOrder::whereBetween('delivery_date', [$startMonth, $endMonth]);
        $deliveryOrdersThisMonth = (clone $doQuery)->count();
        $totalRevenue     = (clone $doQuery)->sum('income') ?? 0;
        $totalUangJalan   = (clone $doQuery)->sum('uang_jalan') ?? 0;
        $totalDistance     = (clone $doQuery)->sum('jarak') ?? 0;

        // ── Maintenance KPIs (current month) ──
        $totalMaintenanceCost = Maintenance::whereBetween('maintenance_date', [$startMonth, $endMonth])
            ->sum('biaya_maintenance') ?? 0;

        // ── Calculated KPIs ──
        $totalOperationalExpense = $totalUangJalan + $totalMaintenanceCost;
        $operationalMargin       = $totalRevenue - $totalOperationalExpense;

        // ── Recent records ──
        $recentDeliveryOrders = DeliveryOrder::with(['client', 'armada', 'driver'])
            ->orderByDesc('delivery_date')
            ->limit(5)
            ->get();

        $recentMaintenances = Maintenance::with(['armada', 'maintenanceType'])
            ->orderByDesc('maintenance_date')
            ->limit(5)
            ->get();

        // ── Monthly chart data (last 6 months) ──
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = Carbon::now()->subMonths($i)->startOfMonth();
            $monthEnd   = Carbon::now()->subMonths($i)->endOfMonth();
            $label      = $monthStart->format('M Y');

            $revenue   = DeliveryOrder::whereBetween('delivery_date', [$monthStart, $monthEnd])->sum('income');
            $uangJalan = DeliveryOrder::whereBetween('delivery_date', [$monthStart, $monthEnd])->sum('uang_jalan');
            $maintCost = Maintenance::whereBetween('maintenance_date', [$monthStart, $monthEnd])->sum('biaya_maintenance');

            $monthlyData[] = [
                'label'   => $label,
                'revenue' => (float) $revenue,
                'expense' => (float) ($uangJalan + $maintCost),
            ];
        }

        return view('dashboard', compact(
            'totalArmada',
            'activeArmada',
            'maintenanceArmada',
            'deliveryOrdersThisMonth',
            'totalRevenue',
            'totalUangJalan',
            'totalMaintenanceCost',
            'totalOperationalExpense',
            'operationalMargin',
            'totalDistance',
            'recentDeliveryOrders',
            'recentMaintenances',
            'monthlyData',
            'startMonth',
            'endMonth'
        ));
    }
}
