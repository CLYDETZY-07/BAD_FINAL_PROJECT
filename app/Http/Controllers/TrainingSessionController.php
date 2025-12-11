<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use App\Models\Coordinator;
use Illuminate\Http\Request;

class TrainingSessionController extends Controller
{
    public function index()
    {
        $items = TrainingSession::with('coordinator')->orderBy('Session_ID', 'desc')->paginate(15);
        return view('sessions.index', ['sessions' => $items]);
    }

    public function create()
    {
        $coordinators = Coordinator::orderBy('name')->get();
        return view('sessions.create', compact('coordinators'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Coordinator_ID' => 'required|integer',
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'nullable|string|max:255',
        ]);

        TrainingSession::create($data);

        return redirect()->route('sessions.index')->with('success', 'Session created.');
    }

    public function show(TrainingSession $session)
    {
        return view('sessions.show', compact('session'));
    }

    public function edit(TrainingSession $session)
    {
        $coordinators = Coordinator::orderBy('name')->get();
        return view('sessions.edit', compact('session', 'coordinators'));
    }

    public function update(Request $request, TrainingSession $session)
    {
        $data = $request->validate([
            'Coordinator_ID' => 'required|integer',
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'nullable|string|max:255',
        ]);

        $session->update($data);

        return redirect()->route('sessions.index')->with('success', 'Session updated.');
    }

    public function destroy(TrainingSession $session)
    {
        $session->delete();
        return redirect()->route('sessions.index')->with('success', 'Session deleted.');
    }
}
