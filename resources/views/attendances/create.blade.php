@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Record Attendance</h1>
    <form action="{{ route('attendances.store') }}" method="POST">
        @include('attendances._form')
    </form>
</div>
@endsection
