<?php
namespace App\Http\Controllers;

use App\Models\Armada;
use Illuminate\Http\Request;

class ArmadaController extends Controller
{
    public function index()
    {
        $items = Armada::all();
        return view('armadas.index', compact('items'));
    }

    public function create()
    {
        
        return view('armadas.create', []);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fleet_number' => 'required',
            'nomor_polisi' => 'required',
            'tipe_kendaraan' => 'required',
            'merk_kendaraan' => 'required',
            'tahun' => 'nullable|integer|min:1900|max:2100',
            'no_mesin' => 'required',
            'no_rangka' => 'nullable|string|max:100|unique:armadas,no_rangka',
            'status_armada' => 'required'
        ]);
        Armada::create($validated);
        return redirect()->route('armadas.index')->with('success', 'Data created successfully.');
    }

    public function edit($id)
    {
        $item = Armada::findOrFail($id);
        
        return view('armadas.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Armada::findOrFail($id);
        $validated = $request->validate([
            'fleet_number' => 'required',
            'nomor_polisi' => 'required',
            'tipe_kendaraan' => 'required',
            'merk_kendaraan' => 'required',
            'tahun' => 'nullable|integer|min:1900|max:2100',
            'no_mesin' => 'required',
            'no_rangka' => 'nullable|string|max:100|unique:armadas,no_rangka,' . $id,
            'status_armada' => 'required'
        ]);
        $item->update($validated);
        return redirect()->route('armadas.index')->with('success', 'Data updated successfully.');
    }

    public function destroy($id)
    {
        $item = Armada::findOrFail($id);
        $item->delete();
        return redirect()->route('armadas.index')->with('success', 'Data deleted successfully.');
    }
}
