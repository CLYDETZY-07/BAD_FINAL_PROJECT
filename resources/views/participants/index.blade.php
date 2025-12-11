@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Participants</h1>
        <a href="{{ route('participants.create') }}" class="btn btn-success">Add Participant</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Contact details</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($participants as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ \Illuminate\Support\Str::limit($p->contact_details, 60) }}</td>
                <td>{{ \Illuminate\Support\Str::limit($p->address, 60) }}</td>
                <td>
                    <a href="{{ route('participants.show', $p) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('participants.edit', $p) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('participants.destroy', $p) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this participant?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">No participants yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $participants->links() }}
</div>
@endsection
