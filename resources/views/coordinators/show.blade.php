@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Coordinator Details</h1>

    <div class="card">
        <div class="card-body">
            <h4>{{ $coordinator->name }}</h4>
            <p><strong>Contact details</strong><br>{{ $coordinator->contact_details }}</p>
            <p><strong>Address</strong><br>{{ $coordinator->address }}</p>

            <a href="{{ route('coordinators.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
