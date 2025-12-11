@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Session</h1>
    <form action="{{ route('sessions.store') }}" method="POST">
        @include('sessions._form')
    </form>
</div>
@endsection
