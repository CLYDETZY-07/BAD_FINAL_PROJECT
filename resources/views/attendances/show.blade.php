@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Attendance Details</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>Participant</strong>: {{ $attendance->participant->name ?? '-' }}</p>
            <p><strong>Session</strong>: {{ $attendance->session->title ?? '-' }}</p>
            <p><strong>Status</strong>: {{ $attendance->status }}</p>
            <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
