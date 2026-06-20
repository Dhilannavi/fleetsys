<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Models\Contract;
use App\Models\Client;
use App\Models\Driver;
use App\Models\Armada;
use Illuminate\Http\Request;

/**
 * DeliveryOrderController
 *
 * Handles all CRUD operations for Delivery Orders (Surat Jalan).
 * A Delivery Order (DO) records a single delivery trip, capturing the
 * route (loading_area → tujuan), distance (jarak), cargo weight/quantity,
 * uang jalan (driver's travel allowance), and gross income from the trip.
 *
 * The `client_id` field is required (non-nullable FK) and must always
 * be selected before submitting the form.
 */
class DeliveryOrderController extends Controller
{
    /**
     * Display a filterable, sortable list of all Delivery Orders.
     *
     * Supports:
     *   - ?status=        filter by delivery status (Selesai, Dalam Perjalanan, etc.)
     *   - ?armada_id=     filter by specific armada/vehicle
     *   - ?driver_id=     filter by specific driver
     *   - ?client_id=     filter by specific client
     *   - ?date_from=     filter records on or after this date (YYYY-MM-DD)
     *   - ?date_to=       filter records on or before this date (YYYY-MM-DD)
     *   - ?loading_area=  filter by origin/loading area (partial match)
     *   - ?tujuan=        filter by destination (partial match)
     *   - ?sort=          sort direction for delivery_date ('asc' or 'desc', default 'desc')
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Start an Eloquent query builder with eager-loaded relations
        // to avoid N+1 queries when rendering driver, armada, contract, and client names.
        $query = DeliveryOrder::with(['driver', 'armada', 'contract', 'client'])
            ->orderBy('delivery_date', $request->get('sort', 'desc') === 'asc' ? 'asc' : 'desc');

        // Filter by status if provided and non-empty
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by armada if provided and non-empty
        if ($request->filled('armada_id')) {
            $query->where('armada_id', $request->armada_id);
        }

        // Filter by driver if provided and non-empty
        if ($request->filled('driver_id')) {
            $query->where('driver_id', $request->driver_id);
        }

        // Filter by client if provided and non-empty
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        // Filter by delivery date range
        if ($request->filled('date_from')) {
            $query->where('delivery_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('delivery_date', '<=', $request->date_to);
        }

        // Filter by loading area (partial, case-insensitive)
        if ($request->filled('loading_area')) {
            $query->where('loading_area', 'like', '%' . $request->loading_area . '%');
        }

        // Filter by destination/tujuan (partial, case-insensitive)
        if ($request->filled('tujuan')) {
            $query->where('tujuan', 'like', '%' . $request->tujuan . '%');
        }

        $items   = $query->get();
        $armadas = Armada::orderBy('nomor_polisi')->get(); // For the filter dropdown
        $drivers = Driver::orderBy('driver_name')->get();  // For the filter dropdown
        $clients = Client::orderBy('client_name')->get();  // For the filter dropdown

        return view('delivery_orders.index', compact('items', 'armadas', 'drivers', 'clients'));
    }

    /**
     * Show the form for creating a new Delivery Order.
     * Passes clients, contracts, drivers, and armadas to populate the dropdowns.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $clients   = Client::orderBy('client_name')->get();
        $contracts = Contract::orderBy('contract_number')->get();
        $drivers   = Driver::orderBy('driver_name')->get();
        $armadas   = Armada::orderBy('nomor_polisi')->get();

        return view('delivery_orders.create', compact('clients', 'contracts', 'drivers', 'armadas'));
    }

    /**
     * Store a newly created Delivery Order in the database.
     *
     * Note: contract_id is nullable because a delivery can be ad-hoc
     * (outside a formal contract / "Tanpa Kontrak").
     * client_id is always required — the client who commissioned the delivery.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'     => 'required|exists:clients,id',            // required FK — triggers the SQL error if missing
            'delivery_date' => 'required|date',
            'contract_id'   => 'nullable|exists:contracts,id',          // nullable: delivery can exist without a contract
            'driver_id'     => 'required|exists:drivers,id',
            'armada_id'     => 'required|exists:armadas,id',
            'loading_area'  => 'required|string|max:255',
            'tujuan'        => 'required|string|max:255',
            'jarak'         => 'required|numeric|min:0',
            'beban_muatan'  => 'required|numeric|min:0',
            'jumlah_muatan' => 'required|numeric|min:0',
            'uang_jalan'    => 'required|numeric|min:0',
            'income'        => 'required|numeric|min:0',
            'status'        => 'required|string',
        ]);

        DeliveryOrder::create($validated);

        return redirect()->route('delivery_orders.index')
            ->with('success', 'Delivery Order berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an existing Delivery Order.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $item      = DeliveryOrder::findOrFail($id);
        $clients   = Client::orderBy('client_name')->get();
        $contracts = Contract::orderBy('contract_number')->get();
        $drivers   = Driver::orderBy('driver_name')->get();
        $armadas   = Armada::orderBy('nomor_polisi')->get();

        return view('delivery_orders.edit', compact('item', 'clients', 'contracts', 'drivers', 'armadas'));
    }

    /**
     * Update an existing Delivery Order in the database.
     *
     * @param  Request  $request
     * @param  int      $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $item = DeliveryOrder::findOrFail($id);

        $validated = $request->validate([
            'client_id'     => 'required|exists:clients,id',            // required FK
            'delivery_date' => 'required|date',
            'contract_id'   => 'nullable|exists:contracts,id',          // nullable: delivery can exist without a contract
            'driver_id'     => 'required|exists:drivers,id',
            'armada_id'     => 'required|exists:armadas,id',
            'loading_area'  => 'required|string|max:255',
            'tujuan'        => 'required|string|max:255',
            'jarak'         => 'required|numeric|min:0',
            'beban_muatan'  => 'required|numeric|min:0',
            'jumlah_muatan' => 'required|numeric|min:0',
            'uang_jalan'    => 'required|numeric|min:0',
            'income'        => 'required|numeric|min:0',
            'status'        => 'required|string',
        ]);

        $item->update($validated);

        return redirect()->route('delivery_orders.index')
            ->with('success', 'Delivery Order berhasil diperbarui.');
    }

    /**
     * Delete a Delivery Order from the database.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $item = DeliveryOrder::findOrFail($id);
        $item->delete();

        return redirect()->route('delivery_orders.index')
            ->with('success', 'Delivery Order berhasil dihapus.');
    }
}
