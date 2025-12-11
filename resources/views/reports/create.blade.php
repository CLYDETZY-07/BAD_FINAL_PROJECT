@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Generate Report</h1>
    <form action="{{ route('reports.store') }}" method="POST">
        @include('reports._form')
    </form>
</div>
@endsection
