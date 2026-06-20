<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\Client;
use App\Models\DeliveryOrder;
use App\Models\Maintenance;
use App\Models\MaintenanceType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * FleetOverviewController
 *
 * Displays operational performance per armada based on
 * Delivery Orders and Maintenance data. Uses separate
 * aggregations to avoid duplicate counting from joins.
 */
class FleetOverviewController extends Controller
{
    /**
     * Fleet Overview index – aggregate performance of all armadas.
     *
     * Uses separate grouped aggregates for DO and Maintenance,
     * then merges by armada_id to prevent row multiplication.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        [$dateFrom, $dateTo, $dateFromValue, $dateToValue] = $this->resolveDateRange($request);

        // ── Build armada query with search/status filters ──
        $armadaQuery = Armada::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $armadaQuery->where(function ($q) use ($search) {
                $q->where('fleet_number', 'like', "%{$search}%")
                  ->orWhere('nomor_polisi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status_armada')) {
            $armadaQuery->where('status_armada', $request->status_armada);
        }

        $armadas = $armadaQuery->orderBy('fleet_number')->get();
        $armadaIds = $armadas->pluck('id')->toArray();

        // ── DO aggregate grouped by armada_id ──
        $doAggQuery = DeliveryOrder::select(
                'armada_id',
                DB::raw('SUM(income) as total_revenue'),
                DB::raw('SUM(uang_jalan) as total_uang_jalan'),
                DB::raw('SUM(jarak) as total_distance'),
                DB::raw('COUNT(*) as total_delivery_orders')
            )
            ->whereIn('armada_id', $armadaIds);

        $doAggQuery->whereBetween('delivery_date', [$dateFromValue, $dateToValue]);

        $doAgg = $doAggQuery->groupBy('armada_id')->get()->keyBy('armada_id');

        // ── Maintenance aggregate grouped by armada_id ──
        $maintAggQuery = Maintenance::select(
                'armada_id',
                DB::raw('SUM(biaya_maintenance) as total_maintenance_cost'),
                DB::raw('COUNT(*) as total_maintenance_records')
            )
            ->whereIn('armada_id', $armadaIds);

        $maintAggQuery->whereBetween('maintenance_date', [$dateFromValue, $dateToValue]);

        $maintAgg = $maintAggQuery->groupBy('armada_id')->get()->keyBy('armada_id');

        // ── Merge aggregates per armada ──
        $fleetData = [];
        foreach ($armadas as $armada) {
            $do   = $doAgg->get($armada->id);
            $mnt  = $maintAgg->get($armada->id);

            $totalRevenue         = (float) ($do->total_revenue ?? 0);
            $totalUangJalan       = (float) ($do->total_uang_jalan ?? 0);
            $totalDistance        = (float) ($do->total_distance ?? 0);
            $totalDeliveryOrders  = (int) ($do->total_delivery_orders ?? 0);
            $totalMaintenanceCost = (float) ($mnt->total_maintenance_cost ?? 0);
            $totalExpense         = $totalUangJalan + $totalMaintenanceCost;
            $operationalMargin    = $totalRevenue - $totalExpense;

            $fleetData[] = [
                'armada'                 => $armada,
                'total_revenue'          => $totalRevenue,
                'total_uang_jalan'       => $totalUangJalan,
                'total_distance'         => $totalDistance,
                'total_delivery_orders'  => $totalDeliveryOrders,
                'total_maintenance_cost' => $totalMaintenanceCost,
                'total_expense'          => $totalExpense,
                'operational_margin'     => $operationalMargin,
            ];
        }

        $fleetCollection = collect($fleetData);

        // ── Summary cards ──
        $summaryRevenue          = $fleetCollection->sum('total_revenue');
        $summaryExpense          = $fleetCollection->sum('total_expense');
        $summaryMargin           = $fleetCollection->sum('operational_margin');
        $summaryDistance         = $fleetCollection->sum('total_distance');
        $summaryDeliveryOrders   = $fleetCollection->sum('total_delivery_orders');
        $summaryUangJalan        = $fleetCollection->sum('total_uang_jalan');
        $summaryMaintenanceCost  = $fleetCollection->sum('total_maintenance_cost');

        // ── Highlight cards ──
        $topRevenue   = $fleetCollection->sortByDesc('total_revenue')->first();
        $highExpense  = $fleetCollection->sortByDesc('total_expense')->first();
        $bestMargin   = $fleetCollection->sortByDesc('operational_margin')->first();
        $overviewChartData = $fleetCollection
            ->sortByDesc('total_revenue')
            ->take(8)
            ->values()
            ->map(function ($fleet) {
                return [
                    'label' => $fleet['armada']->fleet_number,
                    'revenue' => $fleet['total_revenue'],
                    'expense' => $fleet['total_expense'],
                    'margin' => $fleet['operational_margin'],
                ];
            })
            ->all();

        $groupByDay = $dateFrom->diffInDays($dateTo) <= 45;
        $periodFormat = $groupByDay ? 'Y-m-d' : 'Y-m';

        $deliveryTrend = DeliveryOrder::select('delivery_date', 'income', 'uang_jalan', 'jarak')
            ->whereIn('armada_id', $armadaIds)
            ->whereBetween('delivery_date', [$dateFromValue, $dateToValue])
            ->get()
            ->groupBy(function ($deliveryOrder) use ($periodFormat) {
                return Carbon::parse($deliveryOrder->delivery_date)->format($periodFormat);
            });

        $maintenanceTrend = Maintenance::select('maintenance_date', 'biaya_maintenance')
            ->whereIn('armada_id', $armadaIds)
            ->whereBetween('maintenance_date', [$dateFromValue, $dateToValue])
            ->get()
            ->groupBy(function ($maintenance) use ($periodFormat) {
                return Carbon::parse($maintenance->maintenance_date)->format($periodFormat);
            });

        $trendData = [];
        $cursor = $groupByDay ? $dateFrom->copy()->startOfDay() : $dateFrom->copy()->startOfMonth();
        $endCursor = $groupByDay ? $dateTo->copy()->startOfDay() : $dateTo->copy()->startOfMonth();

        while ($cursor->lte($endCursor)) {
            $periodKey = $groupByDay ? $cursor->toDateString() : $cursor->format('Y-m');
            $deliveryRows = $deliveryTrend->get($periodKey, collect());
            $maintenanceRows = $maintenanceTrend->get($periodKey, collect());
            $uangJalan = (float) $deliveryRows->sum('uang_jalan');
            $maintenanceCost = (float) $maintenanceRows->sum('biaya_maintenance');

            $trendData[] = [
                'label' => $groupByDay ? $cursor->format('d M') : $cursor->format('M Y'),
                'revenue' => (float) $deliveryRows->sum('income'),
                'expense' => $uangJalan + $maintenanceCost,
                'distance' => (float) $deliveryRows->sum('jarak'),
            ];

            $groupByDay ? $cursor->addDay() : $cursor->addMonth();
        }

        $statusChartData = [
            ['label' => 'Aktif', 'value' => $armadas->where('status_armada', 'aktif')->count(), 'color' => '#16a34a'],
            ['label' => 'Maintenance', 'value' => $armadas->where('status_armada', 'maintenance')->count(), 'color' => '#d97706'],
            ['label' => 'Tidak Aktif', 'value' => $armadas->where('status_armada', 'tidak aktif')->count(), 'color' => '#6b7280'],
        ];

        $expenseCompositionData = [
            ['label' => 'Uang Jalan', 'value' => $summaryUangJalan, 'color' => '#3b82f6'],
            ['label' => 'Maintenance', 'value' => $summaryMaintenanceCost, 'color' => '#f59e0b'],
        ];

        return view('fleet_overview.index', compact(
            'fleetData',
            'summaryRevenue',
            'summaryExpense',
            'summaryMargin',
            'summaryDistance',
            'summaryDeliveryOrders',
            'summaryUangJalan',
            'summaryMaintenanceCost',
            'topRevenue',
            'highExpense',
            'bestMargin',
            'overviewChartData',
            'trendData',
            'statusChartData',
            'expenseCompositionData',
            'dateFromValue',
            'dateToValue',
            'groupByDay'
        ));
    }

    private function resolveDateRange(Request $request): array
    {
        $dateFrom = $request->filled('date_from')
            ? Carbon::parse($request->date_from)->startOfDay()
            : now()->startOfMonth();

        $dateTo = $request->filled('date_to')
            ? Carbon::parse($request->date_to)->endOfDay()
            : now()->endOfMonth();

        if ($dateFrom->gt($dateTo)) {
            [$dateFrom, $dateTo] = [
                $dateTo->copy()->startOfDay(),
                $dateFrom->copy()->endOfDay(),
            ];
        }

        return [$dateFrom, $dateTo, $dateFrom->toDateString(), $dateTo->toDateString()];
    }

    /**
     * Fleet Performance Detail – single armada.
     *
     * Shows KPI cards, delivery order history, and maintenance history
     * with filters for date range, client, status, and maintenance type.
     *
     * @param  Request  $request
     * @param  Armada   $armada
     * @return \Illuminate\View\View
     */
    public function show(Request $request, Armada $armada)
    {
        // ── DO query with filters ──
        $doQuery = DeliveryOrder::with(['client'])
            ->where('armada_id', $armada->id);

        if ($request->filled('date_from')) {
            $doQuery->where('delivery_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $doQuery->where('delivery_date', '<=', $request->date_to);
        }
        if ($request->filled('client_id')) {
            $doQuery->where('client_id', $request->client_id);
        }
        if ($request->filled('do_status')) {
            $doQuery->where('status', $request->do_status);
        }

        $deliveryOrders = (clone $doQuery)->orderByDesc('delivery_date')->paginate(15, ['*'], 'do_page');

        // Aggregate KPI from DO (without pagination limits)
        $doAgg = (clone $doQuery)->selectRaw('
            SUM(income) as total_revenue,
            SUM(uang_jalan) as total_uang_jalan,
            SUM(jarak) as total_distance,
            COUNT(*) as total_delivery_orders
        ')->first();

        // ── Maintenance query with filters ──
        $maintQuery = Maintenance::with(['maintenanceType'])
            ->where('armada_id', $armada->id);

        if ($request->filled('date_from')) {
            $maintQuery->where('maintenance_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $maintQuery->where('maintenance_date', '<=', $request->date_to);
        }
        if ($request->filled('maintenance_type_id')) {
            $maintQuery->where('maintenance_type_id', $request->maintenance_type_id);
        }

        $maintenances = (clone $maintQuery)->orderByDesc('maintenance_date')->paginate(15, ['*'], 'maint_page');

        // Aggregate KPI from Maintenance
        $maintAgg = (clone $maintQuery)->selectRaw('
            SUM(biaya_maintenance) as total_maintenance_cost,
            COUNT(*) as total_maintenance_records
        ')->first();

        // ── Calculated KPIs ──
        $totalRevenue         = (float) ($doAgg->total_revenue ?? 0);
        $totalUangJalan       = (float) ($doAgg->total_uang_jalan ?? 0);
        $totalDistance        = (float) ($doAgg->total_distance ?? 0);
        $totalDeliveryOrders  = (int) ($doAgg->total_delivery_orders ?? 0);
        $totalMaintenanceCost = (float) ($maintAgg->total_maintenance_cost ?? 0);
        $totalMaintenanceRecords = (int) ($maintAgg->total_maintenance_records ?? 0);
        $totalExpense         = $totalUangJalan + $totalMaintenanceCost;
        $operationalMargin    = $totalRevenue - $totalExpense;

        // ── Filter dropdown data ──
        $clients          = Client::orderBy('client_name')->get();
        $maintenanceTypes = MaintenanceType::orderBy('maintype_name')->get();

        $chartStart = $request->filled('date_from')
            ? Carbon::parse($request->date_from)->startOfDay()
            : $this->firstAvailableFleetDate($doQuery, $maintQuery);
        $chartEnd = $request->filled('date_to')
            ? Carbon::parse($request->date_to)->endOfDay()
            : $this->lastAvailableFleetDate($doQuery, $maintQuery);

        if ($chartStart->gt($chartEnd)) {
            [$chartStart, $chartEnd] = [
                $chartEnd->copy()->startOfDay(),
                $chartStart->copy()->endOfDay(),
            ];
        }

        $chartGroupByDay = $chartStart->diffInDays($chartEnd) <= 45;
        $chartPeriodFormat = $chartGroupByDay ? 'Y-m-d' : 'Y-m';

        $deliveryTrendQuery = clone $doQuery;
        $deliveryTrendQuery->setEagerLoads([]);

        $deliveryTrend = $deliveryTrendQuery
            ->select('delivery_date', 'income', 'uang_jalan')
            ->get()
            ->groupBy(function ($deliveryOrder) use ($chartPeriodFormat) {
                return Carbon::parse($deliveryOrder->delivery_date)->format($chartPeriodFormat);
            });

        $maintenanceTrendQuery = clone $maintQuery;
        $maintenanceTrendQuery->setEagerLoads([]);

        $maintenanceTrend = $maintenanceTrendQuery
            ->select('maintenance_date', 'biaya_maintenance')
            ->get()
            ->groupBy(function ($maintenance) use ($chartPeriodFormat) {
                return Carbon::parse($maintenance->maintenance_date)->format($chartPeriodFormat);
            });

        $monthlyData = [];
        $cursor = $chartGroupByDay ? $chartStart->copy()->startOfDay() : $chartStart->copy()->startOfMonth();
        $endCursor = $chartGroupByDay ? $chartEnd->copy()->startOfDay() : $chartEnd->copy()->startOfMonth();

        while ($cursor->lte($endCursor)) {
            $periodKey = $chartGroupByDay ? $cursor->toDateString() : $cursor->format('Y-m');
            $deliveryRows = $deliveryTrend->get($periodKey, collect());
            $maintenanceRows = $maintenanceTrend->get($periodKey, collect());
            $uangJalan = (float) $deliveryRows->sum('uang_jalan');
            $maintenanceCost = (float) $maintenanceRows->sum('biaya_maintenance');

            $monthlyData[] = [
                'label' => $chartGroupByDay ? $cursor->format('d M') : $cursor->format('M Y'),
                'revenue' => (float) $deliveryRows->sum('income'),
                'expense' => $uangJalan + $maintenanceCost,
                'uang_jalan' => $uangJalan,
                'maintenance' => $maintenanceCost,
            ];

            $chartGroupByDay ? $cursor->addDay() : $cursor->addMonth();
        }

        $chartDateFromValue = $chartStart->toDateString();
        $chartDateToValue = $chartEnd->toDateString();

        return view('fleet_overview.show', compact(
            'armada',
            'deliveryOrders',
            'maintenances',
            'totalRevenue',
            'totalUangJalan',
            'totalDistance',
            'totalDeliveryOrders',
            'totalMaintenanceCost',
            'totalMaintenanceRecords',
            'totalExpense',
            'operationalMargin',
            'clients',
            'maintenanceTypes',
            'monthlyData',
            'chartDateFromValue',
            'chartDateToValue',
            'chartGroupByDay'
        ));
    }

    private function firstAvailableFleetDate($doQuery, $maintQuery): Carbon
    {
        $deliveryQuery = clone $doQuery;
        $deliveryQuery->setEagerLoads([]);

        $maintenanceQuery = clone $maintQuery;
        $maintenanceQuery->setEagerLoads([]);

        $dates = collect([
            $deliveryQuery->min('delivery_date'),
            $maintenanceQuery->min('maintenance_date'),
        ])->filter();

        if ($dates->isEmpty()) {
            return now()->startOfMonth();
        }

        return Carbon::parse($dates->min())->startOfDay();
    }

    private function lastAvailableFleetDate($doQuery, $maintQuery): Carbon
    {
        $deliveryQuery = clone $doQuery;
        $deliveryQuery->setEagerLoads([]);

        $maintenanceQuery = clone $maintQuery;
        $maintenanceQuery->setEagerLoads([]);

        $dates = collect([
            $deliveryQuery->max('delivery_date'),
            $maintenanceQuery->max('maintenance_date'),
        ])->filter();

        if ($dates->isEmpty()) {
            return now()->endOfMonth();
        }

        return Carbon::parse($dates->max())->endOfDay();
    }

    /**
     * Export Fleet Overview index data as CSV.
     */
    public function export(Request $request)
    {
        [, , $dateFromValue, $dateToValue] = $this->resolveDateRange($request);

        // Reuse index logic for data
        $armadaQuery = Armada::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $armadaQuery->where(function ($q) use ($search) {
                $q->where('fleet_number', 'like', "%{$search}%")
                  ->orWhere('nomor_polisi', 'like', "%{$search}%");
            });
        }
        if ($request->filled('status_armada')) {
            $armadaQuery->where('status_armada', $request->status_armada);
        }

        $armadas = $armadaQuery->orderBy('fleet_number')->get();
        $armadaIds = $armadas->pluck('id')->toArray();

        $doAggQuery = DeliveryOrder::select(
                'armada_id',
                DB::raw('SUM(income) as total_revenue'),
                DB::raw('SUM(uang_jalan) as total_uang_jalan'),
                DB::raw('SUM(jarak) as total_distance'),
                DB::raw('COUNT(*) as total_delivery_orders')
            )->whereIn('armada_id', $armadaIds);

        $doAggQuery->whereBetween('delivery_date', [$dateFromValue, $dateToValue]);

        $doAgg = $doAggQuery->groupBy('armada_id')->get()->keyBy('armada_id');

        $maintAggQuery = Maintenance::select(
                'armada_id',
                DB::raw('SUM(biaya_maintenance) as total_maintenance_cost')
            )->whereIn('armada_id', $armadaIds);

        $maintAggQuery->whereBetween('maintenance_date', [$dateFromValue, $dateToValue]);

        $maintAgg = $maintAggQuery->groupBy('armada_id')->get()->keyBy('armada_id');

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="fleet_overview.csv"',
        ];

        $callback = function () use ($armadas, $doAgg, $maintAgg) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // BOM

            fputcsv($file, [
                'Fleet Number', 'Plate Number', 'Status', 'Total Revenue',
                'Total Uang Jalan', 'Total Maintenance Cost', 'Total Expense',
                'Operational Margin', 'Total Distance', 'Total Delivery Orders'
            ]);

            foreach ($armadas as $armada) {
                $do  = $doAgg->get($armada->id);
                $mnt = $maintAgg->get($armada->id);

                $rev  = (float) ($do->total_revenue ?? 0);
                $uj   = (float) ($do->total_uang_jalan ?? 0);
                $dist = (float) ($do->total_distance ?? 0);
                $docs = (int)   ($do->total_delivery_orders ?? 0);
                $mc   = (float) ($mnt->total_maintenance_cost ?? 0);
                $exp  = $uj + $mc;
                $margin = $rev - $exp;

                fputcsv($file, [
                    $armada->fleet_number,
                    $armada->nomor_polisi,
                    $armada->status_armada,
                    $rev, $uj, $mc, $exp, $margin, $dist, $docs
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
