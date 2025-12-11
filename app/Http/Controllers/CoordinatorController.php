<?php

namespace App\Http\Controllers;

use App\Models\Coordinator;
use Illuminate\Http\Request;

class CoordinatorController extends Controller
{
    public function index()
    {
        $items = Coordinator::orderBy('Coordinator_ID', 'desc')->paginate(15);
        return view('coordinators.index', ['coordinators' => $items]);
    }

    public function create()
    {
        return view('coordinators.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact_details' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        Coordinator::create($data);

        return redirect()->route('coordinators.index')->with('success', 'Coordinator created.');
    }

    public function show(Coordinator $coordinator)
    {
        return view('coordinators.show', compact('coordinator'));
    }

    public function edit(Coordinator $coordinator)
    {
        return view('coordinators.edit', compact('coordinator'));
    }

    public function update(Request $request, Coordinator $coordinator)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact_details' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $coordinator->update($data);

        return redirect()->route('coordinators.index')->with('success', 'Coordinator updated.');
    }

    public function destroy(Coordinator $coordinator)
    {
        $coordinator->delete();
        return redirect()->route('coordinators.index')->with('success', 'Coordinator deleted.');
    }
}
