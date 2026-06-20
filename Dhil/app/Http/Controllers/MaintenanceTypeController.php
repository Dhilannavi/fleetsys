<?php
namespace App\Http\Controllers;

use App\Models\MaintenanceType;
use Illuminate\Http\Request;

class MaintenanceTypeController extends Controller
{
    public function index()
    {
        $items = MaintenanceType::all();
        return view('maintenance_types.index', compact('items'));
    }

    public function create()
    {
        return view('maintenance_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'maintype_name' => 'required|max:100|unique:maintenance_types,maintype_name'
        ]);
        MaintenanceType::create($validated);
        return redirect()->route('maintenance_types.index')->with('success', 'Maintenance Type created successfully.');
    }

    public function edit($id)
    {
        $item = MaintenanceType::findOrFail($id);
        return view('maintenance_types.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = MaintenanceType::findOrFail($id);
        $validated = $request->validate([
            'maintype_name' => 'required|max:100|unique:maintenance_types,maintype_name,'.$id
        ]);
        $item->update($validated);
        return redirect()->route('maintenance_types.index')->with('success', 'Maintenance Type updated successfully.');
    }

    public function destroy($id)
    {
        $item = MaintenanceType::findOrFail($id);
        $item->delete();
        return redirect()->route('maintenance_types.index')->with('success', 'Maintenance Type deleted successfully.');
    }
}
