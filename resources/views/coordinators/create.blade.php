@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Coordinator</h1>
    <form action="{{ route('coordinators.store') }}" method="POST">
        @include('coordinators._form')
    </form>
</div>
@endsection
