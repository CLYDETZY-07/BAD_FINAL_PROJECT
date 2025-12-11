<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Participant;
use App\Models\TrainingSession;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $items = Attendance::with(['participant','session'])->orderBy('Attendance_ID', 'desc')->paginate(15);
        return view('attendances.index', ['attendances' => $items]);
    }

    public function create()
    {
        $participants = Participant::orderBy('name')->get();
        $sessions = TrainingSession::orderBy('date','desc')->get();
        return view('attendances.create', compact('participants','sessions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Participant_ID' => 'required|integer',
            'Session_ID' => 'required|integer',
            'status' => 'nullable|string|max:255',
        ]);

        Attendance::create($data);

        return redirect()->route('attendances.index')->with('success', 'Attendance recorded.');
    }

    public function show(Attendance $attendance)
    {
        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $participants = Participant::orderBy('name')->get();
        $sessions = TrainingSession::orderBy('date','desc')->get();
        return view('attendances.edit', compact('attendance','participants','sessions'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $data = $request->validate([
            'Participant_ID' => 'required|integer',
            'Session_ID' => 'required|integer',
            'status' => 'nullable|string|max:255',
        ]);

        $attendance->update($data);

        return redirect()->route('attendances.index')->with('success', 'Attendance updated.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendances.index')->with('success', 'Attendance deleted.');
    }
}
