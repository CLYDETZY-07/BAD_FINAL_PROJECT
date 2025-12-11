@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Admin</h1>
    <form action="{{ route('admins.update', $admin) }}" method="POST">
        @method('PUT')
        @include('admins._form')
    </form>
</div>
@endsection
