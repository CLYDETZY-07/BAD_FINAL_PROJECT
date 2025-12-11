@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Participant</h1>

    <form action="{{ route('participants.store') }}" method="POST">
        @include('participants._form')
    </form>
</div>
@endsection
