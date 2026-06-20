<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Armada;
use App\Models\MaintenanceType;
use Illuminate\Http\Request;

/**
 * MaintenanceController
 *
 * Manages CRUD operations for vehicle Maintenance records.
 *
 * UI Architecture (Master-Detail):
 *   - index()       → Master list of all Armadas with total maintenance count.
 *   - showArmada()  → Detail view: one Armada + its full maintenance history
 *                     with date filtering and sort by date.
 *
 * The biaya_maintenance field is a key INPUT in the DEA analysis,
 * aggregated per vehicle over a date range alongside uang_jalan.
 */
class MaintenanceController extends Controller
{
    /**
     * Display the Master list of all Armadas with their total maintenance count.
     * Based on the Figma "Redesign Manage Maintenance Page" export (VehicleListPage).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // withCount uses the hasMany('maintenances') relationship defined on Armada
        $armadas = Armada::withCount('maintenances')
            ->orderBy('fleet_number')
            ->get();

        return view('maintenances.index', compact('armadas'));
    }

    /**
     * Display the Detail page for a specific Armada:
     * vehicle info card + filterable, sortable maintenance history.
     *
     * Supports:
     *   - ?date_from=            filter maintenance records on or after this date
     *   - ?date_to=              filter maintenance records on or before this date
     *   - ?maintenance_type_id=  filter by maintenance type
     *   - ?sort=                 sort by maintenance_date ('asc' or 'desc', default 'desc')
     *
     * @param  Request  $request
     * @param  int      $armada_id
     * @return \Illuminate\View\View
     */
    public function showArmada(Request $request, $armada_id)
    {
        $armada = Armada::findOrFail($armada_id);

        // Build the maintenance history query for this armada
        $query = Maintenance::with('maintenanceType')
            ->where('armada_id', $armada_id)
            ->orderBy('maintenance_date', $request->get('sort', 'desc') === 'asc' ? 'asc' : 'desc');

        if ($request->filled('date_from')) {
            $query->where('maintenance_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('maintenance_date', '<=', $request->date_to);
        }
        if ($request->filled('maintenance_type_id')) {
            $query->where('maintenance_type_id', $request->maintenance_type_id);
        }

        $maintenances     = $query->get();
        $maintenanceTypes = MaintenanceType::orderBy('maintype_name')->get();

        return view('maintenances.show', compact('armada', 'maintenances', 'maintenanceTypes'));
    }

    /**
     * Show the form for creating a new maintenance record.
     * Accepts optional ?armada_id= query param to pre-select the armada.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        $armadas          = Armada::orderBy('nomor_polisi')->get();
        $maintenanceTypes = MaintenanceType::orderBy('maintype_name')->get();
        $preselectedArmadaId = $request->query('armada_id');

        return view('maintenances.create', compact('armadas', 'maintenanceTypes', 'preselectedArmadaId'));
    }

    /**
     * Store a newly created maintenance record in the database.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'maintenance_date'        => 'required|date',
            'armada_id'               => 'required|exists:armadas,id',
            'maintenance_type_id'     => 'required|exists:maintenance_types,id',
            'odometer'                => 'required|numeric|min:0',
            'biaya_maintenance'       => 'required|numeric|min:0',
            'maintenance_description' => 'nullable|string|max:1000',
        ]);

        Maintenance::create($validated);

        // Redirect back to armada detail page if armada_id is known
        $redirect = $request->filled('armada_id')
            ? redirect()->route('maintenances.armada', $request->armada_id)
            : redirect()->route('maintenances.index');

        return $redirect->with('success', 'Data maintenance berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an existing maintenance record.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $item             = Maintenance::findOrFail($id);
        $armadas          = Armada::orderBy('nomor_polisi')->get();
        $maintenanceTypes = MaintenanceType::orderBy('maintype_name')->get();

        return view('maintenances.edit', compact('item', 'armadas', 'maintenanceTypes'));
    }

    /**
     * Update an existing maintenance record in the database.
     *
     * @param  Request  $request
     * @param  int      $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $item = Maintenance::findOrFail($id);

        $validated = $request->validate([
            'maintenance_date'        => 'required|date',
            'armada_id'               => 'required|exists:armadas,id',
            'maintenance_type_id'     => 'required|exists:maintenance_types,id',
            'odometer'                => 'required|numeric|min:0',
            'biaya_maintenance'       => 'required|numeric|min:0',
            'maintenance_description' => 'nullable|string|max:1000',
        ]);

        $item->update($validated);

        // Redirect back to armada detail page after update
        return redirect()->route('maintenances.armada', $item->armada_id)
            ->with('success', 'Data maintenance berhasil diperbarui.');
    }

    /**
     * Delete a maintenance record from the database.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $item = Maintenance::findOrFail($id);
        $armadaId = $item->armada_id;
        $item->delete();

        return redirect()->route('maintenances.armada', $armadaId)
            ->with('success', 'Data maintenance berhasil dihapus.');
    }
}
