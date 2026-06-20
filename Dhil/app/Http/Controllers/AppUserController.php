<?php
namespace App\Http\Controllers;

use App\Models\AppUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;

class AppUserController extends Controller
{
    public function index()
    {
        $items = AppUser::all();
        return view('app_users.index', compact('items'));
    }

    public function create()
    {
        $roles = \App\Models\Role::all();
        return view('app_users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:app_users',
            'full_name' => 'required',
            'password' => 'required',
            'role_id' => 'required'
        ]);
        $validated['password'] = Hash::make($validated['password']);
        AppUser::create($validated);
        return redirect()->route('app_users.index')->with('success', 'Data created successfully.');
    }

    public function edit($id)
    {
        $item = AppUser::findOrFail($id);
        $roles = \App\Models\Role::all();
        return view('app_users.edit', compact('item', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $item = AppUser::findOrFail($id);
        $validated = $request->validate([
            'username' => 'required',
            'full_name' => 'required',
            'password' => 'nullable',
            'role_id' => 'required'
        ]);
        if (!empty($validated['password'])) { $validated['password'] = Hash::make($validated['password']); } else { unset($validated['password']); }
        $item->update($validated);
        return redirect()->route('app_users.index')->with('success', 'Data updated successfully.');
    }

    public function destroy($id)
    {
        $item = AppUser::findOrFail($id);
        $item->delete();
        return redirect()->route('app_users.index')->with('success', 'Data deleted successfully.');
    }
}
