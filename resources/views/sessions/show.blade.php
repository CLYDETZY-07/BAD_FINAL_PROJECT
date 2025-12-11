@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Session Details</h1>
    <div class="card">
        <div class="card-body">
            <h4>{{ $session->title }}</h4>
            <p><strong>Date</strong>: {{ $session->date }}</p>
            <p><strong>Coordinator</strong>: {{ $session->coordinator->name ?? '-' }}</p>
            <p><strong>Location</strong>: {{ $session->location }}</p>
            <a href="{{ route('sessions.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
