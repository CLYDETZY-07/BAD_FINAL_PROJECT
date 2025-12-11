@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Account</h1>
    <form action="{{ route('accounts.update', $account) }}" method="POST">
        @method('PUT')
        @include('accounts._form')
    </form>
</div>
@endsection
