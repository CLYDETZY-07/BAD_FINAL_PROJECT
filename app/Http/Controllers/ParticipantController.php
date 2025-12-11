<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    /** Display a listing of participants. */
    public function index()
    {
        // Order by the model's primary key rather than assuming 'id'
        $primary = (new Participant())->getKeyName();
        $participants = Participant::orderBy($primary, 'desc')->paginate(15);
        return view('participants.index', compact('participants'));
    }

    /** Show the form for creating a new participant. */
    public function create()
    {
        return view('participants.create');
    }

    /** Store a newly created participant in storage. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact_details' => 'nullable|string|max:1000',
            'address' => 'nullable|string|max:1000',
        ]);

        Participant::create($data);

        return redirect()->route('participants.index')
            ->with('success', 'Participant created successfully.');
    }

    /** Display the specified participant. */
    public function show(Participant $participant)
    {
        return view('participants.show', compact('participant'));
    }

    /** Show the form for editing the specified participant. */
    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    /** Update the specified participant in storage. */
    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact_details' => 'nullable|string|max:1000',
            'address' => 'nullable|string|max:1000',
        ]);

        $participant->update($data);

        return redirect()->route('participants.index')
            ->with('success', 'Participant updated successfully.');
    }

    /** Remove the specified participant from storage. */
    public function destroy(Participant $participant)
    {
        $participant->delete();

        return redirect()->route('participants.index')
            ->with('success', 'Participant deleted successfully.');
    }
}
