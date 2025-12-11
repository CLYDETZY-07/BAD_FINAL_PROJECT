@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Reports</h1>
        <a href="{{ route('reports.create') }}" class="btn btn-success">Generate Report</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <table class="table table-striped">
        <thead><tr><th>#</th><th>Generated Date</th><th>Coordinator</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($reports as $r)
            <tr>
                <td>{{ $r->Report_ID }}</td>
                <td>{{ $r->Generated_Date }}</td>
                <td>{{ $r->coordinator->name ?? '-' }}</td>
                <td>
                    <a href="{{ route('reports.show', $r) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('reports.edit', $r) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('reports.destroy', $r) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this report?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4">No reports yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $reports->links() }}
</div>
@endsection
