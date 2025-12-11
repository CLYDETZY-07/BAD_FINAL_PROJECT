@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Admin Details</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>UserName</strong>: {{ $admin->UserName }}</p>
            <a href="{{ route('admins.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
