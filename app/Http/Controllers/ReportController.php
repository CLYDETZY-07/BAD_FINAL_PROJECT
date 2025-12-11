<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Coordinator;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $items = Report::with('coordinator')->orderBy('Report_ID', 'desc')->paginate(15);
        return view('reports.index', ['reports' => $items]);
    }

    public function create()
    {
        $coordinators = Coordinator::orderBy('name')->get();
        return view('reports.create', compact('coordinators'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'Generated_Date' => 'required|date',
            'Coordinator_ID' => 'required|integer',
        ]);

        Report::create($data);

        return redirect()->route('reports.index')->with('success', 'Report created.');
    }

    public function show(Report $report)
    {
        return view('reports.show', compact('report'));
    }

    public function edit(Report $report)
    {
        $coordinators = Coordinator::orderBy('name')->get();
        return view('reports.edit', compact('report', 'coordinators'));
    }

    public function update(Request $request, Report $report)
    {
        $data = $request->validate([
            'Generated_Date' => 'required|date',
            'Coordinator_ID' => 'required|integer',
        ]);

        $report->update($data);

        return redirect()->route('reports.index')->with('success', 'Report updated.');
    }

    public function destroy(Report $report)
    {
        $report->delete();
        return redirect()->route('reports.index')->with('success', 'Report deleted.');
    }
}
