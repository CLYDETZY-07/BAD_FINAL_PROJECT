@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Report Details</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>Generated Date</strong>: {{ $report->Generated_Date }}</p>
            <p><strong>Coordinator</strong>: {{ $report->coordinator->name ?? '-' }}</p>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
