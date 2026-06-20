<?php
namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $items = Client::all();
        return view('clients.index', compact('items'));
    }

    public function create()
    {
        
        return view('clients.create', []);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required'
        ]);
        Client::create($validated);
        return redirect()->route('clients.index')->with('success', 'Data created successfully.');
    }

    public function edit($id)
    {
        $item = Client::findOrFail($id);
        
        return view('clients.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = Client::findOrFail($id);
        $validated = $request->validate([
            'client_name' => 'required'
        ]);
        $item->update($validated);
        return redirect()->route('clients.index')->with('success', 'Data updated successfully.');
    }

    public function destroy($id)
    {
        $item = Client::findOrFail($id);
        $item->delete();
        return redirect()->route('clients.index')->with('success', 'Data deleted successfully.');
    }
}
