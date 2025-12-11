@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Training Sessions</h1>
        <a href="{{ route('sessions.create') }}" class="btn btn-success">Add Session</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <table class="table table-striped">
        <thead><tr><th>#</th><th>Title</th><th>Date</th><th>Coordinator</th><th>Location</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($sessions as $s)
            <tr>
                <td>{{ $s->Session_ID }}</td>
                <td>{{ $s->title }}</td>
                <td>{{ $s->date }}</td>
                <td>{{ $s->coordinator->name ?? '-' }}</td>
                <td>{{ $s->location }}</td>
                <td>
                    <a href="{{ route('sessions.show', $s) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('sessions.edit', $s) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('sessions.destroy', $s) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this session?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6">No sessions yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $sessions->links() }}
</div>
@endsection
