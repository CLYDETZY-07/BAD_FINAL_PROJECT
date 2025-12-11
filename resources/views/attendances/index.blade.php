@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Attendances</h1>
        <a href="{{ route('attendances.create') }}" class="btn btn-success">Record Attendance</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <table class="table table-striped">
        <thead><tr><th>#</th><th>Participant</th><th>Session</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($attendances as $a)
            <tr>
                <td>{{ $a->Attendance_ID }}</td>
                <td>{{ $a->participant->name ?? '-' }}</td>
                <td>{{ $a->session->title ?? '-' }}</td>
                <td>{{ $a->status }}</td>
                <td>
                    <a href="{{ route('attendances.show', $a) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('attendances.edit', $a) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('attendances.destroy', $a) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this attendance?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5">No attendance records yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $attendances->links() }}
</div>
@endsection
