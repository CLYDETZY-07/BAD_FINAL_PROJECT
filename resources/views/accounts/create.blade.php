@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Add Account</h1>
    <form action="{{ route('accounts.store') }}" method="POST">
        @include('accounts._form')
    </form>
</div>
@endsection
