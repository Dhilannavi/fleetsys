<?php
namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $items = Driver::all();
        return view('drivers.index', compact('items'));
    }

    public function create()
    {
        
        return view('drivers.create', []);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_name' => 'required',
            'nomor_penduduk' => 'required',
            'alamat' => 'required'
        ]);
        Driver::create($validated);
        return redirect()->route('drivers.index')->with('success', 'Data created successfully.');
    }

    public function edit($id)
    {
        $item = Driver::findOrFail($id);
        
        return view('drivers.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Driver::findOrFail($id);
        $validated = $request->validate([
            'driver_name' => 'required',
            'nomor_penduduk' => 'required',
            'alamat' => 'required'
        ]);
        $item->update($validated);
        return redirect()->route('drivers.index')->with('success', 'Data updated successfully.');
    }

    public function destroy($id)
    {
        $item = Driver::findOrFail($id);
        $item->delete();
        return redirect()->route('drivers.index')->with('success', 'Data deleted successfully.');
    }
}
