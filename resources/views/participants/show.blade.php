@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Participant Details</h1>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $participant->name }}</h4>
            <p><strong>Contact details</strong><br>{{ $participant->contact_details }}</p>
            <p><strong>Address</strong><br>{{ $participant->address }}</p>

            <a href="{{ route('participants.edit', $participant) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('participants.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
