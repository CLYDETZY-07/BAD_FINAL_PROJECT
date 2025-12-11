@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Coordinator</h1>
    <form action="{{ route('coordinators.update', $coordinator) }}" method="POST">
        @method('PUT')
        @include('coordinators._form')
    </form>
</div>
@endsection
