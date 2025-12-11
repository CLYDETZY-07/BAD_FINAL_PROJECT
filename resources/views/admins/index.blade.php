@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Admins</h1>
        <a href="{{ route('admins.create') }}" class="btn btn-success">Add Admin</a>
    </div>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <table class="table table-striped">
        <thead><tr><th>#</th><th>UserName</th><th>Actions</th></tr></thead>
        <tbody>
            @forelse($admins as $a)
            <tr>
                <td>{{ $a->Admin_ID }}</td>
                <td>{{ $a->UserName }}</td>
                <td>
                    <a href="{{ route('admins.show', $a) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('admins.edit', $a) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('admins.destroy', $a) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this admin?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3">No admins yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $admins->links() }}
</div>
@endsection
