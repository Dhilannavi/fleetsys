<?php
namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use App\Models\Client;

class ContractController extends Controller
{
    public function index()
    {
        $items = Contract::all();
        return view('contracts.index', compact('items'));
    }

    public function create()
    {
        $clients = \App\Models\Client::all();
        return view('contracts.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contract_number' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'client_id' => 'required'
        ]);
        Contract::create($validated);
        return redirect()->route('contracts.index')->with('success', 'Data created successfully.');
    }

    public function edit($id)
    {
        $item = Contract::findOrFail($id);
        $clients = \App\Models\Client::all();
        return view('contracts.edit', compact('item', 'clients'));
    }

    public function update(Request $request, $id)
    {
        $item = Contract::findOrFail($id);
        $validated = $request->validate([
            'contract_number' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'client_id' => 'required'
        ]);
        $item->update($validated);
        return redirect()->route('contracts.index')->with('success', 'Data updated successfully.');
    }

    public function destroy($id)
    {
        $item = Contract::findOrFail($id);
        $item->delete();
        return redirect()->route('contracts.index')->with('success', 'Data deleted successfully.');
    }
}
