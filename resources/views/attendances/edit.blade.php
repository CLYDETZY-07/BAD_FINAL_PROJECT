@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Attendance</h1>
    <form action="{{ route('attendances.update', $attendance) }}" method="POST">
        @method('PUT')
        @include('attendances._form')
    </form>
</div>
@endsection
