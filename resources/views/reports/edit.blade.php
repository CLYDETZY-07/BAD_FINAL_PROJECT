@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Report</h1>
    <form action="{{ route('reports.update', $report) }}" method="POST">
        @method('PUT')
        @include('reports._form')
    </form>
</div>
@endsection
