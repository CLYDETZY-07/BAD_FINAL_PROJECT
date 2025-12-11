@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Admin</h1>
    <form action="{{ route('admins.store') }}" method="POST">
        @include('admins._form')
    </form>
</div>
@endsection
