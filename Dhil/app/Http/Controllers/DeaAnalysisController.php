<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use App\Models\DeaAnalysis;
use App\Models\DeaResult;
use App\Models\DeliveryOrder;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * DeaAnalysisController
 *
 * Orchestrates the Data Envelopment Analysis (DEA) workflow for fleet efficiency.
 *
 * --- WHAT IS DEA? ---
 * DEA is a non-parametric linear-programming method that benchmarks a set of
 * Decision-Making Units (DMUs – in our case, armadas/vehicles) against each other.
 * Each DMU is rated 0–1 (or ≥1 if deemed "fully efficient").  A score of 1.0 means
 * the vehicle is on the efficiency frontier; a lower score indicates room for cost
 * reduction without sacrificing output.
 *
 * --- INPUTS & OUTPUTS FOR THIS SYSTEM ---
 * • INPUT  (what the vehicle consumes / costs):
 *     - Uang Jalan         : the driver travel allowance paid per DO  (DeliveryOrder.uang_jalan)
 *     - Biaya Maintenance  : accumulated repair/service costs         (Maintenance.biaya_maintenance)
 *   Combined: Total Input Cost = SUM(uang_jalan) + SUM(biaya_maintenance) over the period.
 *
 * • OUTPUTS (what the vehicle produces / generates):
 *     - output1 = Total Jarak    : kilometres driven                  (DeliveryOrder.jarak)
 *     - output2 = Total Pendapatan : gross income from deliveries     (DeliveryOrder.income)
 *
 * The LP is solved by a Python FastAPI microservice listening on port 8001.
 * The Laravel side aggregates raw data, calls the microservice, enriches the
 * response, persists the results, and returns the formatted view.
 */
class DeaAnalysisController extends Controller
{
    /**
     * Display the DEA index page with the filter modal and chip system.
     * No calculation is performed here; results are only shown after POST /calculate.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Pass all armadas so the filter modal can render fleet_number + nomor_polisi chips.
        $armadas = Armada::orderBy('fleet_number')->get();

        return view('dea.index', compact('armadas'));
    }

    /**
     * Run the DEA calculation for the selected armadas and date range.
     *
     * Workflow:
     *   1. Validate user input (min 2 armadas, valid month range).
     *   2. For each selected armada, aggregate:
     *        - Delivery Orders in the period → uang_jalan (input), jarak (output1), income (output2)
     *        - Maintenances in the period    → biaya_maintenance (input)
     *   3. Build the DMU payload and POST it to the FastAPI DEA solver.
     *   4. Enrich the solver's response with derived values (biaya_ideal, potensi_hemat).
     *   5. Persist the analysis snapshot and individual results to the database.
     *   6. Return the enriched results to the view.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function calculate(Request $request)
    {
        // --- Step 1: Validate input ---
        $request->validate([
            'armada_ids' => 'required|array|min:2',   // DEA needs at least 2 DMUs to solve
            'start_date' => 'required|date_format:Y-m',
            'end_date'   => 'required|date_format:Y-m',
        ]);

        $armadaIds   = $request->armada_ids;
        // Convert month-picker values to full date boundaries for DB queries
        $startPeriod = Carbon::createFromFormat('Y-m', $request->start_date)->startOfMonth();
        $endPeriod   = Carbon::createFromFormat('Y-m', $request->end_date)->endOfMonth();

        $dmusPayload = [];

        // --- Step 2: Aggregate data per armada ---
        foreach ($armadaIds as $id) {
            $armada = Armada::find($id);
            if (!$armada) continue; // Skip if armada was deleted after page load

            // ── Delivery Orders within the period ──────────────────────────────
            $deliveryOrders = DeliveryOrder::where('armada_id', $id)
                ->whereBetween('delivery_date', [$startPeriod, $endPeriod])
                ->get();

            $uangJalanSum = $deliveryOrders->sum('uang_jalan'); // part of INPUT
            $jarakSum     = $deliveryOrders->sum('jarak');       // OUTPUT 1: distance driven
            $incomeSum    = $deliveryOrders->sum('income');       // OUTPUT 2: revenue earned

            // ── Maintenances within the period ─────────────────────────────────
            $maintenances = Maintenance::where('armada_id', $id)
                ->whereBetween('maintenance_date', [$startPeriod, $endPeriod])
                ->get();

            $biayaMaintenanceSum = $maintenances->sum('biaya_maintenance'); // part of INPUT

            // ── Combine INPUT = Uang Jalan + Biaya Maintenance ─────────────────
            $inputTotalCost = $uangJalanSum + $biayaMaintenanceSum;

            // Guard against zero values which would cause an unbounded LP problem
            // (DEA solver would return Infinity or error). A minimum of 1 ensures
            // the LP remains bounded while having negligible effect on real data.
            if ($inputTotalCost == 0) $inputTotalCost = 1;
            if ($jarakSum == 0)       $jarakSum        = 1;
            if ($incomeSum == 0)      $incomeSum       = 1;

            $dmusPayload[] = [
                'armada_id'    => (int)$id,
                'fleet_number' => $armada->fleet_number ?? 'FLEET-' . $id, // Primary DMU identifier
                'nomor_polisi' => $armada->nomor_polisi ?? '-',              // License plate for display
                'dmu_name'     => $armada->fleet_number ?? 'FLEET-' . $id,  // Used by Python solver → Peers in fleet_number format
                'input_val'    => (float)$inputTotalCost,  // Single input: total cost
                'output1_val'  => (float)$jarakSum,         // Output 1: km driven
                'output2_val'  => (float)$incomeSum,        // Output 2: income (Rp)
            ];
        }

        // Ensure we still have at least 2 valid DMUs after filtering out missing armadas
        if (count($dmusPayload) < 2) {
            return back()->withErrors([
                'msg' => 'Setidaknya butuh 2 armada dengan data valid untuk analisis DEA.'
            ])->withInput();
        }

        // --- Step 3: Call the Python FastAPI DEA microservice ---
        try {
            $response = Http::post('http://127.0.0.1:8001/calculate', [
                'dmus' => $dmusPayload
            ]);

            if ($response->failed()) {
                return back()->withErrors([
                    'msg' => 'Gagal terhubung ke service DEA (Python FastAPI). Pastikan server Python berjalan.'
                ])->withInput();
            }

            $pythonResults = $response->json();

            // --- Step 4 & 5: Enrich results and persist ---
            // Save the parent analysis record (header/snapshot)
            $analysis = DeaAnalysis::create([
                'start_date' => $request->start_date,
                'end_date'   => $request->end_date,
                'count_dmus' => count($dmusPayload),
                'user_id'    => Auth::check() ? Auth::id() : null,
            ]);

            $finalResults = [];

            foreach ($pythonResults as $res) {
                // Match solver result back to the original payload by fleet_number (now used as dmu_name)
                $originalPayload = collect($dmusPayload)->firstWhere('fleet_number', $res['DMU']);
                $actualCost      = $originalPayload['input_val'];

                // theta (θ) = efficiency score returned by the LP solver
                // If θ = 1.0  → the DMU is on the efficient frontier
                // If θ < 1.0  → the DMU could achieve the same output with θ × actual cost
                $theta = $res['Efisiensi'];

                // Biaya Ideal  = θ × Actual Cost  (the minimum cost an efficient peer would spend)
                $biayaIdeal        = $theta * $actualCost;

                // Potensi Penghematan = how much cost could be saved if the DMU were efficient
                $potensiPenghematan = $actualCost - $biayaIdeal;

                // Build the view-ready result row
                $finalResults[] = [
                    'DMU'              => $res['DMU'],                             // fleet_number (the solver identifier)
                    'fleet_number'     => $originalPayload['fleet_number'] ?? '-', // Fleet number (same as DMU)
                    'nomor_polisi'     => $originalPayload['nomor_polisi'] ?? '-', // License plate for display
                    'Efisiensi'        => $theta,
                    'Status'           => $res['Status'],
                    'Peers'            => $res['Peers'] ?? '-',       // Efficient peers in fleet_number format
                    'Total_Input'      => $actualCost,                 // Biaya Aktual
                    'Kilometer_Tempuh' => $originalPayload['output1_val'], // km driven (output1)
                    'Pendapatan'       => $originalPayload['output2_val'], // income/revenue (output2)
                    'Biaya_Ideal'      => $biayaIdeal,
                    'Potensi_Hemat'    => $potensiPenghematan,
                ];

                // Persist individual DMU result to dea_results table
                DeaResult::create([
                    'dea_analysis_id'  => $analysis->id,
                    'armada_id'        => $originalPayload['armada_id'],
                    'input_total_cost' => $actualCost,
                    'output1_distance' => $originalPayload['output1_val'],
                    'output2_income'   => $originalPayload['output2_val'],
                    'efisiensi'        => $theta,
                    'status'           => $res['Status'],
                    'peers'            => $res['Peers'] ?? '',
                    'slack_input'      => $res['Slack_Input']   ?? 0,
                    'slack_output1'    => $res['Slack_Output1'] ?? 0,
                    'slack_output2'    => $res['Slack_Output2'] ?? 0,
                    'biaya_ideal'      => $biayaIdeal,
                    'potensi_penghematan' => $potensiPenghematan,
                ]);
            }

            // --- Step 6: Return results to view, sorted best→worst efficiency ---
            $armadas = Armada::orderBy('fleet_number')->get();

            return view('dea.index', [
                'armadas' => $armadas,
                'results' => collect($finalResults)->sortByDesc('Efisiensi')->values()->all(),
            ]);

        } catch (\Exception $e) {
            return back()->withErrors([
                'msg' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ])->withInput();
        }
    }

    /**
     * Display list of saved DEA analysis sessions (DEA History).
     * Does NOT recalculate or call the Python solver.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function history(Request $request)
    {
        $query = DeaAnalysis::with(['results', 'user'])
            ->withCount('results');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('start_date', 'like', "%{$search}%")
                  ->orWhere('end_date', 'like', "%{$search}%");
            });
        }

        // Date range filter on created_at
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $analyses = $query->orderByDesc('created_at')->paginate(10);

        // Compute summary stats per analysis
        foreach ($analyses as $analysis) {
            $results = $analysis->results;
            $analysis->avg_efficiency    = $results->count() > 0 ? $results->avg('efisiensi') : 0;
            $analysis->efficient_count   = $results->where('efisiensi', '>=', 1)->count();
            $analysis->inefficient_count = $results->where('efisiensi', '<', 1)->count();
            $analysis->total_savings     = $results->sum('potensi_penghematan');
        }

        return view('dea.history', compact('analyses'));
    }

    /**
     * Display stored results of a single DEA analysis session.
     * Read-only – does NOT call the Python solver.
     *
     * @param  DeaAnalysis  $analysis
     * @return \Illuminate\View\View
     */
    public function historyShow(DeaAnalysis $analysis)
    {
        $analysis->load(['results.armada', 'user']);

        $results = $analysis->results;
        $avgEfficiency    = $results->count() > 0 ? $results->avg('efisiensi') : 0;
        $efficientCount   = $results->where('efisiensi', '>=', 1)->count();
        $inefficientCount = $results->where('efisiensi', '<', 1)->count();
        $totalSavings     = $results->sum('potensi_penghematan');

        return view('dea.history-detail', compact(
            'analysis',
            'results',
            'avgEfficiency',
            'efficientCount',
            'inefficientCount',
            'totalSavings'
        ));
    }

    /**
     * Export a single DEA analysis's results as CSV.
     *
     * @param  DeaAnalysis  $analysis
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function historyExport(DeaAnalysis $analysis)
    {
        $analysis->load(['results.armada']);

        $filename = 'dea_history_' . $analysis->start_date . '_' . $analysis->end_date . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($analysis) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // BOM

            fputcsv($file, [
                'Fleet Number', 'Plate Number', 'Operational Cost', 'Revenue',
                'Distance', 'Efficiency Score', 'Status', 'Peers',
                'Ideal Cost', 'Potential Savings'
            ]);

            foreach ($analysis->results as $result) {
                fputcsv($file, [
                    $result->armada->fleet_number ?? 'Armada #' . $result->armada_id,
                    $result->armada->nomor_polisi ?? '-',
                    $result->input_total_cost,
                    $result->output2_income,
                    $result->output1_distance,
                    $result->efisiensi,
                    $result->status,
                    $result->peers,
                    $result->biaya_ideal,
                    $result->potensi_penghematan,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Delete a DEA analysis session (admin only).
     * Results are cascade-deleted via FK constraint.
     *
     * @param  DeaAnalysis  $analysis
     * @return \Illuminate\Http\RedirectResponse
     */
    public function historyDestroy(DeaAnalysis $analysis)
    {
        $analysis->delete();

        return redirect()->route('dea.history')
            ->with('success', 'Sesi analisis DEA berhasil dihapus.');
    }
}

