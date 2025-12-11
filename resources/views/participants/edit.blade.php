@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Participant</h1>

    <form action="{{ route('participants.update', $participant) }}" method="POST">
        @method('PUT')
        @include('participants._form')
    </form>
</div>
@endsection
