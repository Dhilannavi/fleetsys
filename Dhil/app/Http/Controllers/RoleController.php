<?php
namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RoleController extends Controller
{
    public function index()
    {
        $items = Role::all();
        return view('roles.index', compact('items'));
    }

    public function create()
    {
        
        return view('roles.create', []);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_name' => 'required'
        ]);
        
        Role::create($validated);
        return redirect()->route('roles.index')->with('success', 'Data created successfully.');
    }

    public function edit($id)
    {
        $item = Role::findOrFail($id);
        
        return view('roles.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Role::findOrFail($id);
        $validated = $request->validate([
            'role_name' => 'required'
        ]);
        
        $item->update($validated);
        return redirect()->route('roles.index')->with('success', 'Data updated successfully.');
    }

    public function destroy($id)
    {
        $item = Role::findOrFail($id);
        $item->delete();
        return redirect()->route('roles.index')->with('success', 'Data deleted successfully.');
    }
}
