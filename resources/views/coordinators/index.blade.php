@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Coordinators</h1>
        <a href="{{ route('coordinators.create') }}" class="btn btn-success">Add Coordinator</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($coordinators as $c)
            <tr>
                <td>{{ $c->Coordinator_ID }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ \Illuminate\Support\Str::limit($c->contact_details, 60) }}</td>
                <td>{{ \Illuminate\Support\Str::limit($c->address, 60) }}</td>
                <td>
                    <a href="{{ route('coordinators.show', $c) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('coordinators.edit', $c) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('coordinators.destroy', $c) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this coordinator?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5">No coordinators yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $coordinators->links() }}
</div>
@endsection
